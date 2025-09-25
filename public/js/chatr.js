import Chart from 'chart.js/auto';

     document.addEventListener('DOMContentLoaded', () => {
         // Taux de présence par étudiant
         const ctxEtudiants = document.getElementById('chartEtudiants').getContext('2d');
         new Chart(ctxEtudiants, {
             type: 'bar',
             data: {
                 labels: JSON.parse(document.getElementById('chartEtudiants').dataset.labels || '[]'),
                 datasets: [{
                     label: 'Taux de présence (%)',
                     data: JSON.parse(document.getElementById('chartEtudiants').dataset.data || '[]'),
                     backgroundColor: JSON.parse(document.getElementById('chartEtudiants').dataset.bgColors || '[]'),
                     borderColor: JSON.parse(document.getElementById('chartEtudiants').dataset.borderColors || '[]'),
                     borderWidth: 1
                 }]
             },
             options: {
                 responsive: true,
                 maintainAspectRatio: false,
                 scales: {
                     y: {
                         beginAtZero: true,
                         max: 100,
                         ticks: {
                             callback: value => value + '%'
                         }
                     }
                 },
                 plugins: {
                     legend: { display: false }
                 }
             }
         });

         // Taux de présence par classe
         const ctxClasses = document.getElementById('chartClasses').getContext('2d');
         new Chart(ctxClasses, {
             type: 'doughnut',
             data: {
                 labels: JSON.parse(document.getElementById('chartClasses').dataset.labels || '[]'),
                 datasets: [{
                     data: JSON.parse(document.getElementById('chartClasses').dataset.data || '[]'),
                     backgroundColor: [
                         'rgba(34, 197, 94, 0.8)',
                         'rgba(59, 130, 246, 0.8)',
                         'rgba(245, 158, 11, 0.8)',
                         'rgba(239, 68, 68, 0.8)',
                         'rgba(168, 85, 247, 0.8)',
                         'rgba(236, 72, 153, 0.8)'
                     ],
                     borderColor: [
                         'rgb(34, 197, 94)',
                         'rgb(59, 130, 246)',
                         'rgb(245, 158, 11)',
                         'rgb(239, 68, 68)',
                         'rgb(168, 85, 247)',
                         'rgb(236, 72, 153)'
                     ],
                     borderWidth: 2
                 }]
             },
             options: {
                 responsive: true,
                 maintainAspectRatio: false,
                 plugins: {
                     legend: { position: 'bottom' },
                     tooltip: {
                         callbacks: {
                             label: context => `${context.label}: ${context.parsed}%`
                         }
                     }
                 }
             }
         });

         // Volume de cours par type
         const ctxVolume = document.getElementById('chartVolume').getContext('2d');
         new Chart(ctxVolume, {
             type: 'pie',
             data: {
                 labels: ['Présentiel', 'E-learning', 'Workshop'],
                 datasets: [{
                     data: JSON.parse(document.getElementById('chartVolume').dataset.data || '[0,0,0]'),
                     backgroundColor: [
                         'rgba(34, 197, 94, 0.8)',
                         'rgba(59, 130, 246, 0.8)',
                         'rgba(245, 158, 11, 0.8)'
                     ],
                     borderColor: [
                         'rgb(34, 197, 94)',
                         'rgb(59, 130, 246)',
                         'rgb(245, 158, 11)'
                     ],
                     borderWidth: 2
                 }]
             },
             options: {
                 responsive: true,
                 maintainAspectRatio: false,
                 plugins: {
                     legend: { position: 'bottom' }
                 }
             }
         });
     });
