/**
 * Contact Form Validator - Validation côté client pour le formulaire de contact
 * Le Vintage Magazine
 */

class ContactFormValidator {
  constructor(formId) {
    this.form = document.getElementById(formId);
    this.submitBtn = this.form.querySelector('.submit-btn');
    this.btnText = this.submitBtn.querySelector('.btn-text');
    this.btnLoading = this.submitBtn.querySelector('.btn-loading');
    this.formSuccess = document.getElementById('formSuccess');

    // Règles de validation pour chaque champ
    this.validationRules = {
      firstName: {
        required: true,
        minLength: 2,
        maxLength: 50,
        pattern: /^[a-zA-ZÀ-ÿ\s\-']+$/,
        messages: {
          required: 'Le prénom est obligatoire',
          minLength: 'Le prénom doit contenir au moins 2 caractères',
          maxLength: 'Le prénom ne peut pas dépasser 50 caractères',
          pattern: 'Le prénom ne peut contenir que des lettres, espaces, tirets et apostrophes'
        }
      },
      lastName: {
        required: true,
        minLength: 2,
        maxLength: 50,
        pattern: /^[a-zA-ZÀ-ÿ\s\-']+$/,
        messages: {
          required: 'Le nom est obligatoire',
          minLength: 'Le nom doit contenir au moins 2 caractères',
          maxLength: 'Le nom ne peut pas dépasser 50 caractères',
          pattern: 'Le nom ne peut contenir que des lettres, espaces, tirets et apostrophes'
        }
      },
      email: {
        required: true,
        pattern: /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/,
        messages: {
          required: 'L\'email est obligatoire',
          pattern: 'Veuillez saisir une adresse email valide'
        }
      },
      phone: {
        required: false,
        pattern: /^(?:(?:\+|00)33|0)\s*[1-9](?:[\s.-]*\d{2}){4}$/,
        messages: {
          pattern: 'Veuillez saisir un numéro de téléphone français valide'
        }
      },
      subject: {
        required: true,
        messages: {
          required: 'Veuillez sélectionner un sujet'
        }
      },
      message: {
        required: true,
        minLength: 10,
        maxLength: 1000,
        messages: {
          required: 'Le message est obligatoire',
          minLength: 'Le message doit contenir au moins 10 caractères',
          maxLength: 'Le message ne peut pas dépasser 1000 caractères'
        }
      },
      privacy: {
        required: true,
        messages: {
          required: 'Vous devez accepter la politique de confidentialité'
        }
      }
    };

    this.init();
  }

  init() {
    // Validation en temps réel
    Object.keys(this.validationRules).forEach(fieldName => {
      const field = document.getElementById(fieldName);
      if (field) {
        // Validation à la perte de focus
        field.addEventListener('blur', () => {
          this.validateField(fieldName);
        });

        // Suppression des erreurs pendant la saisie
        field.addEventListener('input', () => {
          this.clearFieldError(fieldName);
        });

        // Pour les checkboxes
        if (field.type === 'checkbox') {
          field.addEventListener('change', () => {
            this.validateField(fieldName);
          });
        }
      }
    });

    // Soumission du formulaire
    this.form.addEventListener('submit', (e) => {
      this.handleSubmit(e);
    });
  }

  validateField(fieldName) {
    const field = document.getElementById(fieldName);
    const rules = this.validationRules[fieldName];
    const errorElement = document.getElementById(`${fieldName}Error`);
    const formGroup = field.closest('.form-group');

    let isValid = true;
    let errorMessage = '';

    // Vérification des règles
    if (rules.required && !field.value.trim()) {
      isValid = false;
      errorMessage = rules.messages.required;
    } else if (field.value.trim() && rules.pattern && !rules.pattern.test(field.value.trim())) {
      isValid = false;
      errorMessage = rules.messages.pattern;
    } else if (field.value.trim() && rules.minLength && field.value.trim().length < rules.minLength) {
      isValid = false;
      errorMessage = rules.messages.minLength;
    } else if (field.value.trim() && rules.maxLength && field.value.trim().length > rules.maxLength) {
      isValid = false;
      errorMessage = rules.messages.maxLength;
    }

    // Gestion de l'affichage des erreurs
    if (!isValid) {
      errorElement.textContent = errorMessage;
      errorElement.style.display = 'block';
      formGroup.classList.add('error');
      formGroup.classList.remove('success');
      field.classList.add('error');
      field.classList.remove('success');
    } else if (field.value.trim()) {
      errorElement.style.display = 'none';
      formGroup.classList.remove('error');
      formGroup.classList.add('success');
      field.classList.remove('error');
      field.classList.add('success');
    } else {
      errorElement.style.display = 'none';
      formGroup.classList.remove('error', 'success');
      field.classList.remove('error', 'success');
    }

    return isValid;
  }

  clearFieldError(fieldName) {
    const errorElement = document.getElementById(`${fieldName}Error`);
    const formGroup = document.getElementById(fieldName).closest('.form-group');

    errorElement.style.display = 'none';
    formGroup.classList.remove('error');
  }

  validateForm() {
    let isValid = true;
    let firstErrorField = null;

    Object.keys(this.validationRules).forEach(fieldName => {
      if (!this.validateField(fieldName)) {
        isValid = false;
        if (!firstErrorField) {
          firstErrorField = fieldName;
        }
      }
    });

    // Scroll vers le premier champ en erreur
    if (!isValid && firstErrorField) {
      const errorField = document.getElementById(firstErrorField);
      errorField.scrollIntoView({ behavior: 'smooth', block: 'center' });
      errorField.focus();
    }

    return isValid;
  }

  async handleSubmit(e) {
    e.preventDefault();

    if (!this.validateForm()) {
      return;
    }

    // État de chargement
    this.setLoadingState(true);

    try {
      // Simulation d'un appel API (remplacer par votre logique d'envoi réelle)
      await this.submitForm();

      // Succès
      this.showSuccess();

    } catch (error) {
      console.error('Erreur lors de l\'envoi du formulaire:', error);
      alert('Une erreur est survenue lors de l\'envoi du message. Veuillez réessayer.');
    } finally {
      this.setLoadingState(false);
    }
  }

  async submitForm() {
    // Simulation d'un délai réseau
    await new Promise(resolve => setTimeout(resolve, 2000));

    // Ici vous pouvez ajouter votre logique d'envoi réelle
    // Par exemple : fetch('/api/contact', { method: 'POST', body: formData })

    const formData = new FormData(this.form);
    const data = Object.fromEntries(formData.entries());

    console.log('Données du formulaire:', data);

    // TODO: Implémenter l'envoi réel du formulaire
    // Pour l'instant, simuler un succès
  }

  setLoadingState(isLoading) {
    this.submitBtn.disabled = isLoading;

    if (isLoading) {
      this.btnText.style.display = 'none';
      this.btnLoading.style.display = 'flex';
    } else {
      this.btnText.style.display = 'inline';
      this.btnLoading.style.display = 'none';
    }
  }

  showSuccess() {
    // Masquer le formulaire
    this.form.style.display = 'none';

    // Afficher le message de succès
    this.formSuccess.style.display = 'block';

    // Scroll vers le message de succès
    this.formSuccess.scrollIntoView({ behavior: 'smooth', block: 'center' });

    // Optionnel : réinitialiser le formulaire après un délai
    setTimeout(() => {
      this.form.reset();
      this.form.style.display = 'block';
      this.formSuccess.style.display = 'none';

      // Réinitialiser les classes de validation
      this.form.querySelectorAll('.form-group').forEach(group => {
        group.classList.remove('error', 'success');
      });
      this.form.querySelectorAll('input, select, textarea').forEach(field => {
        field.classList.remove('error', 'success');
      });
    }, 5000);
  }
}

// Initialisation de la validation du formulaire
document.addEventListener('DOMContentLoaded', () => {
  // Vérifier si nous sommes sur la page de contact
  if (document.getElementById('contactForm')) {
    new ContactFormValidator('contactForm');
  }
});

// Fonction utilitaire pour la validation en temps réel des champs individuels
window.validateField = function(fieldName) {
  const validator = new ContactFormValidator('contactForm');
  return validator.validateField(fieldName);
};
