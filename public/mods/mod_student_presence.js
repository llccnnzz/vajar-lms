$(function () {
    let html5QrcodeScanner = new Html5QrcodeScanner("qr-scanner", {
        fps: 30,
        qrbox: { width: 300, height: 300 },
    });

    html5QrcodeScanner.render(onScanSuccess, onScanFailure);

    async function onScanSuccess(decodedText, decodedResult) {
        const data = await $.ajax({
            url: `${$("meta[name=base-url]").attr("content")}/student/presence`,
            method: "post",
            dataType: "json",
        });
        console.log(data);
    }

    function onScanFailure(error) {
        console.warn(`Code scan error = ${error}`);
    }
});
