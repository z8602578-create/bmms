<!DOCTYPE html>
<html>
<head><title>Camera Test</title></head>
<body>
<video id="v" autoplay playsinline style="width:400px;border:1px solid red;"></video><br>
<button id="start">Start</button>
<button id="cap">Capture</button><br>
<img id="preview" style="width:400px;">
<p id="info">---</p>
<script>
const v = document.getElementById('v');
const info = document.getElementById('info');
let stream;

document.getElementById('start').onclick = async () => {
    stream = await navigator.mediaDevices.getUserMedia({video: true});
    v.srcObject = stream;
    await v.play();
    info.textContent = 'Playing: ' + v.videoWidth + 'x' + v.videoHeight;
    
    // Poll until we get real dimensions
    const wait = setInterval(() => {
        info.textContent = 'Dims: ' + v.videoWidth + 'x' + v.videoHeight + ' readyState: ' + v.readyState;
        if (v.videoWidth > 0) clearInterval(wait);
    }, 200);
};

document.getElementById('cap').onclick = () => {
    info.textContent = 'Capturing: ' + v.videoWidth + 'x' + v.videoHeight;
    const c = document.createElement('canvas');
    c.width = v.videoWidth || 640;
    c.height = v.videoHeight || 480;
    c.getContext('2d').drawImage(v, 0, 0);
    document.getElementById('preview').src = c.toDataURL('image/jpeg');
};
</script>
</body>
</html>
