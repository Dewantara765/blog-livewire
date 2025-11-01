import './bootstrap';
import 'alpinejs';

class MyUploadAdapter {
    constructor(loader, csrfToken) {
        this.loader = loader;
        this.csrfToken = csrfToken;
    }
    upload() {
        return this.loader.file
            .then(file => new Promise((resolve, reject) => {
                const data = new FormData();
                data.append('upload', file);
                data.append('_token', this.csrfToken);  // Include CSRF token
                fetch('/ckeditor/upload', {
                    method: 'POST',
                    body: data,
                })
                .then(response => response.json())
                .then(result => {
                    if (result.url) {
                        resolve({ default: result.url });
                    } else {
                        reject(result.error.message);
                    }
                })
                .catch(reject);
            }));
    }
    abort() {
        // Handle abort if needed
    }
}
window.MyUploadAdapter = MyUploadAdapter; 
