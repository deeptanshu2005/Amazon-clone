const video = document.getElementById("video");
const canvas = document.getElementById("canvas");
const ctx = canvas.getContext("2d");

// Start Camera
navigator.mediaDevices.getUserMedia({
    video: { facingMode: "environment" },
    audio: false
})
.then(stream => {
    video.srcObject = stream;
})
.catch(err => {
    alert("Camera access denied");
});

// Capture Photo
function capturePhoto() {
    canvas.width = video.videoWidth;
    canvas.height = video.videoHeight;
    ctx.drawImage(video, 0, 0);

    const imageData = canvas.toDataURL("image/png");
    console.log("Captured Image:", imageData);

    alert("Violation Captured Successfully!");
    
    
    // Later you can send imageData to server
}
function captureAndGo() {
    alert("Violation Captured!");
    goTo('dashboard.html');
}