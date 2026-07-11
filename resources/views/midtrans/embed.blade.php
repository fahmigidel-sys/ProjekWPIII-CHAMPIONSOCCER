<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Midtrans Pay</title>
    <style>
        body { margin: 0; padding: 0; background: transparent; width: 100vw; height: 100vh; overflow: hidden; }
        /* Memastikan iframe midtrans memenuhi layar penuh */
        #snap-midtrans { width: 100% !important; height: 100% !important; }
        .loading {
            position: absolute; inset: 0; display: flex; flex-direction: column; align-items: center; justify-content: center;
            font-family: sans-serif; color: #64748b; font-size: 14px; background: transparent;
        }
        .spinner {
            width: 40px; height: 40px; border: 3px solid #e2e8f0; border-top-color: #3b82f6; border-radius: 50%;
            animation: spin 1s linear infinite; margin-bottom: 15px;
        }
        @keyframes spin { to { transform: rotate(360deg); } }
    </style>
</head>
<body>
    <div class="loading" id="loader">
        <div class="spinner"></div>
        Memuat antarmuka Midtrans...
    </div>

    <script src="{{ $snapUrl }}" data-client-key="{{ $clientKey }}"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            var token = '{{ $token }}';
            
            function openSnap() {
                if (typeof window.snap !== 'undefined') {
                    // Pakai snap.pay() supaya dia otomatis membuat overlay screen-full di dalam iframe ini!
                    window.snap.pay(token, {
                        onSuccess: function(result) {
                            window.parent.postMessage({ type: 'SNAP_SUCCESS', result: result }, '*');
                        },
                        onPending: function(result) {
                            window.parent.postMessage({ type: 'SNAP_PENDING', result: result }, '*');
                        },
                        onError: function(result) {
                            window.parent.postMessage({ type: 'SNAP_ERROR', result: result }, '*');
                        },
                        onClose: function() {
                            window.parent.postMessage({ type: 'SNAP_CLOSE' }, '*');
                        }
                    });
                } else {
                    setTimeout(openSnap, 100);
                }
            }
            openSnap();
        });
    </script>
</body>
</html>
