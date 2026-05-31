const H24 = 86400000;

// Sync avec le serveur seulement si localStorage vide
if (tempsRestantServeur > 0) {
    const existant = localStorage.getItem('dernierBooster_' + pseudo);
    if (!existant) {
        localStorage.setItem('dernierBooster_' + pseudo, new Date().getTime() - (H24 - tempsRestantServeur * 1000));
    }
}

function openPack(type) {
    fetch('booster.php?type=' + type)
        .then(function(res) { return res.json(); })
        .then(function(data) {

            if (data.error) {
                alert(data.error);
                return;
            }

            const contenu = document.getElementById('booster-contenu');
            contenu.innerHTML = '';

            for (let i = 0; i < data.cartes.length; i++) {
                const div = document.createElement('div');
                div.classList.add('booster-card');
                div.innerHTML = '<img src="' + data.cartes[i].image + '" alt="' + data.cartes[i].titre + '"><p>' + data.cartes[i].titre + '</p><span>' + data.cartes[i].rarete + '</span>';
                contenu.appendChild(div);
            }

            document.querySelector('.booster-choix').style.display = 'none';
            document.getElementById('booster-open-card').style.display = 'block';

            // Correction : sauvegarde avec le pseudo
            localStorage.setItem('dernierBooster_' + pseudo, new Date().getTime());
            setTimeout(verifierTimer, 100);
        })
        .catch(function() { alert('Erreur ouverture'); });
}

function verifierTimer() {
    const derniere = localStorage.getItem('dernierBooster_' + pseudo);
    const maintenant = new Date().getTime();
    const timer = document.getElementById('timer-global');
    const boutons = ['btn-commun', 'btn-rare', 'btn-legendaire'];

    if (derniere && (maintenant - derniere) < H24) {
        const r = H24 - (maintenant - derniere);
        timer.textContent = 'Prochain booster : ' + Math.floor(r/3600000) + 'h ' + Math.floor((r%3600000)/60000) + 'm ' + Math.floor((r%60000)/1000) + 's';
        timer.style.color = 'red';
        for (let i = 0; i < boutons.length; i++) { document.getElementById(boutons[i]).disabled = true; document.getElementById(boutons[i]).textContent = 'Indisponible'; }
    } else {
        timer.textContent = 'Disponible !';
        timer.style.color = 'green';
        for (let i = 0; i < boutons.length; i++) { document.getElementById(boutons[i]).disabled = false; document.getElementById(boutons[i]).textContent = 'Ouvrir'; }
    }
}

window.onload = function() {
    verifierTimer();
    setInterval(verifierTimer, 1000);
    document.getElementById('btn-commun').addEventListener('click', function() { openPack('commun'); });
    document.getElementById('btn-rare').addEventListener('click', function() { openPack('rare'); });
    document.getElementById('btn-legendaire').addEventListener('click', function() { openPack('legendaire'); });
    document.getElementById('btn-fermer').addEventListener('click', function() {
        document.getElementById('booster-open-card').style.display = 'none';
        document.querySelector('.booster-choix').style.display = 'flex';
    });
};