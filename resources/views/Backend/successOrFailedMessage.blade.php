@if(session('success') || session('error'))
    <style>
        .toast-container {
            position: fixed;
            top: 20px;
            right: 20px;
            z-index: 9999;
            max-width: 350px;
        }

        .custom-toast {
            background: white;
            border-radius: 12px;
            box-shadow: 0 8px 32px rgba(0, 0, 0, 0.15);
            border: none;
            margin-bottom: 10px;
            animation: slideInRight 0.4s ease-out;
            overflow: hidden;
        }

        .custom-toast.success {
            border-left: 5px solid #28a745;
        }

        .custom-toast.error {
            border-left: 5px solid #dc3545;
        }

        .toast-header {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
            border-bottom: 1px solid #dee2e6;
            padding: 12px 16px;
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .toast-header.success {
            background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);
            color: #155724;
        }

        .toast-header.error {
            background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);
            color: #721c24;
        }

        .toast-icon {
            width: 20px;
            height: 20px;
            margin-right: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            font-size: 12px;
            font-weight: bold;
        }

        .toast-icon.success {
            background: #28a745;
            color: white;
        }

        .toast-icon.error {
            background: #dc3545;
            color: white;
        }

        .toast-title {
            font-weight: 600;
            font-size: 14px;
            margin: 0;
            flex-grow: 1;
        }

        .toast-close {
            background: none;
            border: none;
            font-size: 18px;
            cursor: pointer;
            color: #6c757d;
            padding: 0;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.2s ease;
        }

        .toast-close:hover {
            background: rgba(0, 0, 0, 0.1);
            color: #000;
        }

        .toast-body {
            padding: 16px;
            color: #333;
            font-size: 14px;
            line-height: 1.4;
        }

        @keyframes slideInRight {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        @keyframes slideOutRight {
            from {
                transform: translateX(0);
                opacity: 1;
            }
            to {
                transform: translateX(100%);
                opacity: 0;
            }
        }

        .toast-fade-out {
            animation: slideOutRight 0.3s ease-in forwards;
        }

        @media (max-width: 576px) {
            .toast-container {
                top: 10px;
                right: 10px;
                left: 10px;
                max-width: none;
            }
        }
    </style>

    <div class="toast-container">
        @if(session('success'))
            <div class="custom-toast success" id="successToast">
                <div class="toast-header success">
                    <div class="toast-icon success">✓</div>
                    <div class="toast-title">Success</div>
                    <button class="toast-close" onclick="closeToast('successToast')">&times;</button>
                </div>
                <div class="toast-body">
                    {{ session('success') }}
                </div>
            </div>
        @endif

        @if(session('error'))
            <div class="custom-toast error" id="errorToast">
                <div class="toast-header error">
                    <div class="toast-icon error">!</div>
                    <div class="toast-title">Error</div>
                    <button class="toast-close" onclick="closeToast('errorToast')">&times;</button>
                </div>
                <div class="toast-body">
                    {{ session('error') }}
                </div>
            </div>
        @endif
    </div>

    <script>
        function closeToast(toastId) {
            const toast = document.getElementById(toastId);
            if (toast) {
                toast.classList.add('toast-fade-out');
                setTimeout(() => {
                    toast.remove();
                }, 300);
            }
        }

        // Auto-hide toasts after 5 seconds
        document.addEventListener('DOMContentLoaded', function() {
            const toasts = document.querySelectorAll('.custom-toast');
            toasts.forEach(toast => {
                setTimeout(() => {
                    if (toast && toast.parentNode) {
                        toast.classList.add('toast-fade-out');
                        setTimeout(() => {
                            if (toast.parentNode) {
                                toast.remove();
                            }
                        }, 300);
                    }
                }, 5000);
            });
        });
    </script>
@endif
