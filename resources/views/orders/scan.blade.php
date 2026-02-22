@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row">
        <div class="col-md-6 offset-md-3">
            <div class="card">
                <div class="card-header">
                    <h5><i class="fas fa-camera"></i> Scan Barcode</h5>
                </div>
                <div class="card-body text-center">
                    <div id="scanner-container" style="width: 100%; height: 300px;"></div>
                    <div id="scan-result" class="mt-3"></div>
                    
                    <button id="start-scanner" class="btn btn-primary mt-3">
                        <i class="fas fa-play"></i> Start Scanner
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<script src="https://unpkg.com/html5-qrcode/minified/html5-qrcode.min.js"></script>
<script>
let html5QrcodeScanner = null;

document.getElementById('start-scanner').addEventListener('click', function() {
    if (!html5QrcodeScanner) {
        html5QrcodeScanner = new Html5QrcodeScanner(
            "scanner-container", 
            { fps: 10, qrbox: 250 }
        );
        
        html5QrcodeScanner.render(onScanSuccess, onScanError);
    }
});

function onScanSuccess(decodedText, decodedResult) {
    // Handle barcode scan
    fetch('/api/products/' + decodedText)
        .then(response => response.json())
        .then(data => {
            document.getElementById('scan-result').innerHTML = `
                <div class="alert alert-success">
                    <h6>Product Found!</h6>
                    <p>${data.name} - Stock: ${data.current_stock} ${data.unit}</p>
                </div>
            `;
        });
}

function onScanError(error) {
    console.warn(error);
}
</script>
@endsection