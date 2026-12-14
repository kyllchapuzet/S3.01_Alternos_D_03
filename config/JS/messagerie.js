// Au chargement de la page, on descend tout en bas de la conversation
const zoneMessages = document.getElementById('zone-messages');
zoneMessages.scrollTop = zoneMessages.scrollHeight;

// Redemande la page au serveur et remplace seulement la zone des messages
function actualiser() {
    fetch(window.location.href)
        .then(function (reponse) { return reponse.text(); })
        .then(function (html) {
            const page = new DOMParser().parseFromString(html, 'text/html');
            zoneMessages.innerHTML = page.getElementById('zone-messages').innerHTML;
            zoneMessages.scrollTop = zoneMessages.scrollHeight;
        });
}

// On actualise toutes les 5 secondes
setInterval(actualiser, 5000);