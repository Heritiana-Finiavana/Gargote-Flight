(function () {
    'use strict';

    document.addEventListener('DOMContentLoaded', function () {
        const canvas = document.getElementById('dashboardEvolutionChart');
        const loading = document.getElementById('dashboardChartLoading');
        const empty = document.getElementById('dashboardChartEmpty');
        const error = document.getElementById('dashboardChartError');
        const container = document.getElementById('dashboardChartContainer');

        if (!canvas) {
            return;
        }

        const config = window.dashboardChartConfig || {};
        const endpoint = config.endpoint || '/api/dashboard/evolution';
        const url = endpoint + window.location.search;

        fetch(url)
            .then(function (response) {
                if (!response.ok) {
                    throw new Error('Erreur de chargement');
                }

                return response.json();
            })
            .then(function (data) {
                const revenue = Array.isArray(data.revenue)
                    ? data.revenue
                    : [];

                const labels = Array.isArray(data.labels)
                    ? data.labels
                    : [];

                const hasData = revenue.some(function (value) {
                    return Number(value) > 0;
                });

                if (!labels.length || !hasData) {
                    loading.classList.add('hidden');
                    empty.classList.remove('hidden');
                    return;
                }

                new Chart(canvas, {
                    type: 'line',
                    data: {
                        labels: labels,
                        datasets: [{
                            label: 'Chiffre d’affaires',
                            data: revenue,
                            borderColor: '#059669',
                            backgroundColor: 'rgba(5, 150, 105, 0.15)',
                            borderWidth: 2,
                            pointRadius: 3,
                            tension: 0.3,
                            fill: true
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        scales: {
                            y: {
                                beginAtZero: true
                            }
                        },
                        plugins: {
                            legend: {
                                display: false
                            }
                        }
                    }
                });

                loading.classList.add('hidden');
                container.classList.remove('hidden');
            })
            .catch(function () {
                loading.classList.add('hidden');
                error.classList.remove('hidden');
            });
    });
})();
