$(function () {
    let html5QrcodeScanner = new Html5QrcodeScanner("qr-scanner", {
        fps: 30,
        qrbox: { width: 300, height: 300 },
    });

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);

    function onScanSuccess(decodedText, decodedResult) {
        console.log("");
    }

    function onScanFailure(error) {
        console.warn(`Code scan error = ${error}`);
    }
});
