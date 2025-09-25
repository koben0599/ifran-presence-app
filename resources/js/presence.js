document.addEventListener('DOMContentLoaded', function() {
    console.log('presence.js chargé');

    // Vérifier les éléments clés
    const presenceForm = document.getElementById('presenceForm');
    console.log('presenceForm trouvé:', !!presenceForm);

    const masterCheckbox = document.getElementById('masterCheckbox');
    console.log('masterCheckbox trouvé:', !!masterCheckbox);

    const studentCheckboxes = document.querySelectorAll('.student-checkbox');
    console.log('studentCheckboxes trouvés:', studentCheckboxes.length);

    const studentRows = document.querySelectorAll('.student-row');
    console.log('studentRows trouvés:', studentRows.length);

    const submitBtn = document.getElementById('submitBtn');
    console.log('submitBtn trouvé:', !!submitBtn);

    const submitText = document.getElementById('submitText');
    console.log('submitText trouvé:', !!submitText);

    const spinner = document.getElementById('spinner');
    console.log('spinner trouvé:', !!spinner);

    const selectAllBtn = document.getElementById('selectAll');
    console.log('selectAllBtn trouvé:', !!selectAllBtn);

    const deselectAllBtn = document.getElementById('deselectAll');
    console.log('deselectAllBtn trouvé:', !!deselectAllBtn);

    const quickButtons = document.querySelectorAll('.quick-present, .quick-retard, .quick-absent');
    console.log('Boutons d\'action rapide trouvés:', quickButtons.length);
    quickButtons.forEach(button => {
        console.log('Bouton:', button.className, 'data-student-id:', button.getAttribute('data-student-id'));
    });

    // Gestion de la case principale
    if (masterCheckbox) {
        masterCheckbox.addEventListener('change', function() {
            console.log('masterCheckbox changé:', this.checked);
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
                if (this.checked) {
                    const id = checkbox.getAttribute('data-student-id');
                    console.log('Mise à jour select pour étudiant:', id);
                    const select = document.querySelector(`select[name="presences[${id}]"]`);
                    if (select) {
                        select.value = 'present';
                        console.log(`Statut mis à jour pour ${id}: present`);
                    } else {
                        console.error(`Select non trouvé pour étudiant ${id}`);
                    }
                }
            });
        });
    } else {
        console.error('masterCheckbox non trouvé');
    }

    // Gestion de "Tout sélectionner"
    if (selectAllBtn) {
        selectAllBtn.addEventListener('click', function() {
            console.log('Clic sur Tout sélectionner');
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = true;
                const id = checkbox.getAttribute('data-student-id');
                console.log('Mise à jour select pour étudiant:', id);
                const select = document.querySelector(`select[name="presences[${id}]"]`);
                if (select) {
                    select.value = 'present';
                    console.log(`Statut mis à jour pour ${id}: present`);
                } else {
                    console.error(`Select non trouvé pour étudiant ${id}`);
                }
            });
            if (masterCheckbox) masterCheckbox.checked = true;
        });
    } else {
        console.error('selectAllBtn non trouvé');
    }

    // Gestion de "Tout désélectionner"
    if (deselectAllBtn) {
        deselectAllBtn.addEventListener('click', function() {
            console.log('Clic sur Tout désélectionner');
            studentCheckboxes.forEach(checkbox => {
                checkbox.checked = false;
            });
            if (masterCheckbox) masterCheckbox.checked = false;
        });
    } else {
        console.error('deselectAllBtn non trouvé');
    }

    // Gestion des actions rapides
    quickButtons.forEach(button => {
        button.addEventListener('click', function() {
            const studentId = this.getAttribute('data-student-id');
            console.log('Clic sur bouton:', this.classList.toString(), 'pour étudiant:', studentId);
            const select = document.querySelector(`select[name="presences[${studentId}]"]`);
            if (select) {
                let status = '';
                if (this.classList.contains('quick-present')) {
                    status = 'present';
                    select.value = status;
                    select.classList.add('ring-2', 'ring-green-400');
                } else if (this.classList.contains('quick-retard')) {
                    status = 'retard';
                    select.value = status;
                    select.classList.add('ring-2', 'ring-yellow-400');
                } else if (this.classList.contains('quick-absent')) {
                    status = 'absent';
                    select.value = status;
                    select.classList.add('ring-2', 'ring-red-400');
                }
                console.log(`Statut mis à jour pour ${studentId}: ${status}`);
                setTimeout(() => select.classList.remove('ring-2', 'ring-green-400', 'ring-yellow-400', 'ring-red-400'), 500);
            } else {
                console.error(`Select non trouvé pour étudiant ${studentId}`);
            }
        });
    });

    // Gestion des cases individuelles
    studentCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            console.log('Checkbox changé pour étudiant:', this.getAttribute('data-student-id'));
            const allChecked = Array.from(studentCheckboxes).every(cb => cb.checked);
            const someChecked = Array.from(studentCheckboxes).some(cb => cb.checked);
            if (masterCheckbox) {
                masterCheckbox.checked = allChecked;
                masterCheckbox.indeterminate = someChecked && !allChecked;
            }
        });
    });

    // Gestion des surlignages des lignes
    studentCheckboxes.forEach((checkbox, idx) => {
        checkbox.addEventListener('change', function() {
            console.log('Surlignage ligne pour étudiant:', this.getAttribute('data-student-id'));
            if (this.checked) {
                studentRows[idx].classList.add('bg-blue-100');
            } else {
                studentRows[idx].classList.remove('bg-blue-100');
            }
        });
    });

    // Gestion de la soumission du formulaire
    if (presenceForm) {
        presenceForm.addEventListener('submit', function(e) {
            e.preventDefault();
            console.log('Soumission du formulaire');
            submitBtn.disabled = true;
            submitText.textContent = 'Enregistrement...';
            spinner.classList.remove('hidden');

            fetch(presenceForm.action, {
                method: 'POST',
                body: new FormData(presenceForm),
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                    'Accept': 'application/json'
                }
            })
            .then(response => {
                console.log('Réponse AJAX:', response.status);
                return response.json();
            })
            .then(data => {
                console.log('Données JSON:', data);
                if (data.success) {
                    window.location.href = '/enseignant';
                } else {
                    alert('Erreur lors de l\'enregistrement : ' + (data.message || 'Erreur inconnue'));
                }
            })
            .catch(error => {
                console.error('Erreur AJAX:', error);
                alert('Une erreur est survenue.');
            })
            .finally(() => {
                submitBtn.disabled = false;
                submitText.textContent = 'Enregistrer les présences';
                spinner.classList.add('hidden');
            });
        });
    } else {
        console.error('presenceForm non trouvé');
    }
});

