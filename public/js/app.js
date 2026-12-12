'use strict';

// Confirmation avant suppression
document.querySelectorAll('.delete-form').forEach((form) => {
  form.addEventListener('submit', (event) => {
    if (!window.confirm('Supprimer cette tâche ?')) {
      event.preventDefault();
    }
  });
});

// Bouton d'envoi désactivé tant que le champ est vide
document.querySelectorAll('.task-form').forEach((form) => {
  const input = form.querySelector('input[type="text"]');
  const button = form.querySelector('[data-needs-title]');
  const refresh = () => { button.disabled = input.value.trim() === ''; };

  input.addEventListener('input', refresh);
  refresh();
});
