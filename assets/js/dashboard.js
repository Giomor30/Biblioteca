document.addEventListener('DOMContentLoaded', function() {
    const prestamosActivos = window.dashboardData.prestamosActivos;
    const totalPrestamos = window.dashboardData.totalPrestamos;
    const prestamosVencidos = window.dashboardData.prestamosVencidos;
    const totalLibros = window.dashboardData.totalLibros;

    const prestamosCtx = document.getElementById('prestamosChart').getContext('2d');
    new Chart(prestamosCtx, {
        type: 'bar',
        data: {
            labels: ['Activos', 'Devueltos', 'Vencidos'],
            datasets: [{
                label: 'Préstamos',
                data: [prestamosActivos, totalPrestamos - prestamosActivos, prestamosVencidos],
                backgroundColor: [
                    'rgba(102, 126, 234, 0.8)',
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Estado de Préstamos'
                }
            }
        }
    });

    const estadoLibrosCtx = document.getElementById('estadoLibrosChart').getContext('2d');
    new Chart(estadoLibrosCtx, {
        type: 'doughnut',
        data: {
            labels: ['Total Libros', 'Préstamos Activos'],
            datasets: [{
                data: [totalLibros, prestamosActivos],
                backgroundColor: [
                    'rgba(102, 126, 234, 0.8)',
                    'rgba(255, 206, 86, 0.8)'
                ]
            }]
        },
        options: {
            responsive: true,
            plugins: {
                title: {
                    display: true,
                    text: 'Libros vs Préstamos'
                }
            }
        }
    });
});

