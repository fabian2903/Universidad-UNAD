const ctx = document.getElementById('glucoseChart');

new Chart(ctx, {

    type: 'bar',

    data: {

        labels: nombresPacientes,

        datasets: [{

            label: 'Nivel de Glucosa',

            data: glucosaPacientes,

            borderWidth: 2

        }]

    },

    options: {

        responsive: true,

        scales: {

            y: {

                beginAtZero: true

            }

        }

    }

});