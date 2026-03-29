var loaderCanvas = document.getElementById("circularLoader");

if (loaderCanvas) {
    var ctx = loaderCanvas.getContext("2d");
    var al = 0;
    var start = 4.72;
    var cw = ctx.canvas.width;
    var ch = ctx.canvas.height;
    var diff;

    function progressSim() {
        diff = ((al / 100) * Math.PI * 2 * 10).toFixed(2);

        ctx.clearRect(0, 0, cw, ch);
        ctx.lineWidth = 17;
        ctx.fillStyle = "#4285f4";
        ctx.strokeStyle = "#4285f4";
        ctx.textAlign = "center";
        ctx.font = "28px monospace";

        ctx.fillText(al + "%", cw * 0.52, ch * 0.5 + 5);

        ctx.beginPath();
        ctx.arc(100, 100, 75, start, diff / 10 + start, false);
        ctx.stroke();

        if (al >= 100) {
            clearTimeout(sim);
        }

        al++;
    }

    var sim = setInterval(progressSim, 50);
}
