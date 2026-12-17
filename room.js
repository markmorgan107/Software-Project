const room = document.querySelector('.video-container');
const api = 'signal.php?id=' + room.dataset.id;
const csrf = document.querySelector('[name=csrf]').value;
const statusLine = document.getElementById('connection');
const localVideo = document.getElementById('local');
const remoteVideo = document.getElementById('remote');
let recorder, relayPeer, stream, pc, cursor = 0, screenStream, active = false;
let token;
async function send(data) {
    const payload = JSON.stringify({...data, token});
    const res = await fetch(api,{method:'POST',body:new URLSearchParams({csrf,payload}),keepalive:true});
    if(!res.ok) throw Error('Room unavailable');
}
function closeMedia() {
    active=false;
    if(recorder){
        recorder.stop();
        fetch(mediaUrl(token),{method:'POST',body:new URLSearchParams({csrf,stop:1}),keepalive:true});
        recorder=null;
    }
    relayPeer=null;
    pc?.close();
    for(const source of [stream,screenStream])source?.getTracks().forEach(t=>t.stop());
    remoteVideo.srcObject=null;
    localVideo.srcObject=null;
    document.querySelector('#connect').hidden=false;
}
function createPeer() {
    pc?.close();
    const conn = pc = new RTCPeerConnection();
    stream.getTracks().forEach(t=>conn.addTrack(t,stream));
    conn.ontrack = event => remoteVideo.srcObject=event.streams[0];
    conn.onconnectionstatechange = () => {
        if(conn===pc)statusLine.textContent = 'Media · '+conn.connectionState;
    };
    return conn;
}
async function describe(conn, to) {
    await conn.setLocalDescription();
    if(conn.iceGatheringState!=='complete')await new Promise(resolve=>{
        conn.onicegatheringstatechange=()=>{if(conn.iceGatheringState==='complete')resolve()};
        setTimeout(resolve,4000);
    });
    if(!active || conn!==pc)return;
    if(!conn.localDescription.sdp.includes('candidate:')){
        await send({type:'relay',to});
        return;
    }
    if(active && conn===pc) await send({...conn.localDescription.toJSON(),to});
}
async function poll(){
    if(!active)return;
    try{
        const res=await fetch(api+'&after='+cursor);
        if(!res.ok)throw Error('Room unavailable');
        for(const row of await res.json()){
            cursor=row.id;
            const msg=JSON.parse(row.payload);
            if(msg.to && msg.to!==token)continue;
            if(msg.type==='relay'){
                await send({type:'accept',to:msg.token});
                startRelay(msg.token);
            }else if(msg.type==='accept'){
                startRelay(msg.token);
            }else if(msg.type==='ready' && room.dataset.role==='advisor'){
                if(msg.token)await describe(createPeer(),msg.token);
            }else if(msg.type==='offer' && room.dataset.role==='student'){
                const conn=createPeer();
                await conn.setRemoteDescription(msg);
                await describe(conn,msg.token);
            }else if(msg.type==='answer' && pc?.signalingState==='have-local-offer'){
                await pc.setRemoteDescription(msg);
            }else if(msg.type==='leave'){
                closeMedia();
                statusLine.textContent='Participant left';
            }
        }
        if(active)setTimeout(poll,1000);
    }catch(err){closeMedia();statusLine.textContent='Session unavailable. Rejoin to retry.';}
}
document.querySelector('#connect').onclick=async function(){
    this.hidden=true;
    try{
        token=crypto.randomUUID();
        stream=await navigator.mediaDevices.getUserMedia({audio:true,video:true});
        localVideo.srcObject=stream;
        active=true;
        statusLine.textContent='Waiting for participant';
        await send({type:'ready'});
        const ping=setInterval(()=>{
            if(!active || relayPeer || pc?.connectionState==='connected'){clearInterval(ping);return;}
            send({type:'ready'});
        },45000);
        poll();
    }catch(err){closeMedia();statusLine.textContent='Check camera and microphone access, then retry.';}
};
for(const kind of ['audio','video']){
    document.getElementById(kind).onclick=function(){
        const track=stream?.getTracks().find(t=>t.kind===kind);
        if(track){track.enabled=!track.enabled;this.style.opacity=track.enabled?'1':'.45';}
    };
}
document.getElementById('share').onclick=async()=>{
    const sender=pc?.getSenders().find(s=>s.track?.kind==='video');
    if(!active || (!sender && !recorder))return;
    try{
        screenStream=await navigator.mediaDevices.getDisplayMedia({video:true});
        const track=screenStream.getVideoTracks()[0];
        if(recorder){
            relayVideo=track;
            track.onended=()=>relayVideo=null;
            return;
        }
        await sender.replaceTrack(track);
        track.onended=()=>sender.replaceTrack(stream.getVideoTracks()[0]);
    }catch(err){statusLine.textContent='Screen sharing unavailable';}
};
window.addEventListener('pagehide',()=>{if(active){send({type:'leave'});closeMedia();}});

// Local relay for browsers without a direct ICE route. Keep each chunk short.
const mediaUrl = id => 'media.php?id='+room.dataset.id+'&token='+encodeURIComponent(id);
const format='video/webm; codecs="vp8,opus"';
let relayVideo;
function startRelay(peer){
    if(relayPeer===peer)return;
    pc?.close();
    pc=null;
    relayPeer=peer;
    statusLine.textContent='Local media relay';
    const canvas=document.createElement('canvas');
    canvas.width=480; canvas.height=320;
    const ctx=canvas.getContext('2d');
    const display=document.createElement('video');
    display.muted=true;
    display.autoplay=true;
    const paint=setInterval(()=>{
        if(!active || relayPeer!==peer){clearInterval(paint);return;}
        if(relayVideo && display.srcObject?.getVideoTracks()[0]!==relayVideo)display.srcObject=new MediaStream([relayVideo]);
        ctx.drawImage(relayVideo?display:localVideo,0,0,480,320);
    },80);
    const combined=canvas.captureStream(12);
    combined.addTrack(stream.getAudioTracks()[0]);
    recorder?.stop();
    recorder=new MediaRecorder(combined,{mimeType:format,videoBitsPerSecond:420000});
    let seq=0;
    recorder.ondataavailable=async event=>{
        if(!event.data.size || !active || relayPeer!==peer)return;
        const data=new FormData();
        data.append('csrf',csrf);
        data.append('seq',seq++);
        data.append('chunk',event.data);
        const res=await fetch(mediaUrl(token),{method:'POST',body:data});
        if(!res.ok){closeMedia();statusLine.textContent='Relay stopped';}
    };
    recorder.start(400);
    const source=new MediaSource();
    remoteVideo.srcObject=null;
    remoteVideo.src=URL.createObjectURL(source);
    source.addEventListener('sourceopen',async()=>{
        const buffer=source.addSourceBuffer(format);
        let next=0;
        try{
            while(active && relayPeer===peer){
                const res=await fetch(mediaUrl(peer)+'&seq='+next);
                if(!res.ok)throw Error();
                if(res.status===204){await new Promise(done=>setTimeout(done,180));continue;}
                const bytes=await res.arrayBuffer();
                if(!active || relayPeer!==peer)break;
                await new Promise((done,fail)=>{
                    buffer.onupdateend=done;buffer.onerror=fail;buffer.appendBuffer(bytes);
                });
                next++;
                if(remoteVideo.paused)remoteVideo.play().catch(()=>remoteVideo.controls=true);
            }
        }catch(err){if(active){closeMedia();statusLine.textContent='Relay unavailable';}}
    },{once:true});
}
