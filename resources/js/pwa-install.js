let deferredPrompt = null;

window.addEventListener('beforeinstallprompt', event => {

    event.preventDefault();

    deferredPrompt = event;

    const button = document.getElementById('installPwa');

    if (button) {
        button.style.display = 'block';
    }

});

async function installRFFApp() {

    if (!deferredPrompt) {
        alert('Please use your browser menu to install this app.');
        return;
    }

    deferredPrompt.prompt();

    const result = await deferredPrompt.userChoice;

    console.log('PWA Install:', result.outcome);

    deferredPrompt = null;

    const button = document.getElementById('installPwa');

    if (button) {
        button.style.display = 'none';
    }

}

window.addEventListener('appinstalled', () => {

    console.log('RFF Tournament installed successfully.');

});