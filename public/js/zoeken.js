const zoekveld = document.getElementById('zoek');
const resultaten = document.getElementById('resultaten');
let timer;

zoekveld.addEventListener('input', function () {
    clearTimeout(timer);

    timer = setTimeout(function () {
        const url = '/recipes?zoek=' + encodeURIComponent(zoekveld.value);

        fetch(url, {
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
            .then(function (response) {
                return response.text();
            })
            .then(function (html) {
                resultaten.innerHTML = html;
                history.replaceState(null, '', url);
            });
    }, 300);
});
