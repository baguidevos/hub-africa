/*
// FilamentForms Application JavaScript

class FilamentFormsApp {
    constructor() {
        this.currentSection = 'home';
        this.currentForm = null;
        this.formFields = [];
        this.selectedField = null;
        this.fieldIdCounter = 1;

        // Data from the application
        this.data = {
            forms: [
                {
                    id: 1,
                    title: "Enquête de satisfaction client",
                    description: "Aidez-nous à améliorer notre service en partageant votre expérience",
                    status: "active",
                    responses: 47,
                    created_at: "2025-09-25",
                    fields: [
                        { id: 1, type: "text", label: "Nom complet", required: true, placeholder: "Votre nom et prénom" },
                        { id: 2, type: "email", label: "Adresse e-mail", required: true, placeholder: "votre.email@exemple.com" },
                        { id: 3, type: "radio", label: "Comment évaluez-vous notre service ?", required: true, options: ["Excellent", "Très bien", "Correct", "Médiocre", "Mauvais"] },
                        { id: 4, type: "textarea", label: "Commentaires additionnels", required: false, placeholder: "Vos suggestions d'amélioration..." }
                    ]
                },
                {
                    id: 2,
                    title: "Inscription Formation Laravel",
                    description: "Formulaire d'inscription pour la formation Laravel avancée",
                    status: "active",
                    responses: 23,
                    created_at: "2025-09-20"
                },
                {
                    id: 3,
                    title: "Feedback Produit",
                    description: "Votre avis sur notre nouveau produit",
                    status: "draft",
                    responses: 8,
                    created_at: "2025-09-18"
                }
            ],
            fieldTypes: [
                { type: "text", label: "Champ texte", icon: "📝", description: "Saisie de texte court" },
                { type: "textarea", label: "Zone de texte", icon: "📄", description: "Saisie de texte long" },
                { type: "select", label: "Liste déroulante", icon: "📋", description: "Choix unique dans une liste" },
                { type: "radio", label: "Boutons radio", icon: "⚪", description: "Choix unique parmi plusieurs options" },
                { type: "checkbox", label: "Cases à cocher", icon: "☑️", description: "Choix multiple" },
                { type: "date", label: "Date", icon: "📅", description: "Sélection de date" },
                { type: "email", label: "Email", icon: "📧", description: "Adresse e-mail" },
                { type: "file", label: "Fichier", icon: "📎", description: "Upload de fichier" }
            ],
            responses: [
                {
                    id: 1,
                    form_id: 1,
                    respondent: "Marie Dubois",
                    email: "marie@exemple.com",
                    submitted_at: "2025-09-29 14:30",
                    answers: {
                        "1": "Marie Dubois",
                        "2": "marie@exemple.com",
                        "3": "Excellent",
                        "4": "Service très professionnel, équipe à l'écoute."
                    }
                },
                {
                    id: 2,
                    form_id: 1,
                    respondent: "Jean Martin",
                    email: "jean@exemple.com",
                    submitted_at: "2025-09-29 16:45",
                    answers: {
                        "1": "Jean Martin",
                        "2": "jean@exemple.com",
                        "3": "Très bien",
                        "4": "Quelques améliorations possibles sur les délais."
                    }
                }
            ]
        };

        this.init();
    }

    init() {
        this.setupNavigation();
        this.setupFormBuilder();
        this.setupDashboard();
        this.setupPublicForm();
        this.setupAnalytics();
        this.setupModal();
    }

    // Navigation Management
    setupNavigation() {
        const navButtons = document.querySelectorAll('.nav-btn');
        const actionButtons = document.querySelectorAll('[data-action^="goto-"]');

        navButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const section = btn.dataset.section;
                this.navigateToSection(section);
            });
        });

        actionButtons.forEach(btn => {
            btn.addEventListener('click', () => {
                const action = btn.dataset.action;
                const section = action.replace('goto-', '');
                this.navigateToSection(section);
            });
        });
    }

    navigateToSection(section) {
        // Hide all sections
        document.querySelectorAll('.section').forEach(s => s.classList.remove('active'));
        document.querySelectorAll('.nav-btn').forEach(btn => btn.classList.remove('active'));

        // Show target section
        document.getElementById(section).classList.add('active');
        document.querySelector(`[data-section="${section}"]`).classList.add('active');

        this.currentSection = section;

        // Initialize section-specific content
        if (section === 'dashboard') {
            this.renderFormsList();
        } else if (section === 'analytics') {
            this.renderAnalytics();
        } else if (section === 'builder') {
            this.initFormBuilder();
        }
    }

    // Form Builder
    setupFormBuilder() {
        this.renderFieldTypes();
        this.setupBuilderEvents();
    }

    initFormBuilder() {
        this.formFields = [];
        this.selectedField = null;
        this.fieldIdCounter = 1;
        this.renderWorkspace();
        this.renderPropertiesPanel();
    }

    renderFieldTypes() {
        const container = document.getElementById('fieldTypes');
        container.innerHTML = this.data.fieldTypes.map(fieldType => `
            <div class="field-type" data-type="${fieldType.type}">
                <div class="field-type__icon">${fieldType.icon}</div>
                <div class="field-type__content">
                    <h4>${fieldType.label}</h4>
                    <p>${fieldType.description}</p>
                </div>
            </div>
        `).join('');
    }

    setupBuilderEvents() {
        // Add field to workspace
        document.addEventListener('click', (e) => {
            if (e.target.closest('.field-type')) {
                const fieldType = e.target.closest('.field-type');
                const type = fieldType.dataset.type;
                this.addFieldToWorkspace(type);
            }
        });

        // Select field in workspace
        document.addEventListener('click', (e) => {
            if (e.target.closest('.form-field')) {
                const fieldEl = e.target.closest('.form-field');
                const fieldId = parseInt(fieldEl.dataset.fieldId);
                this.selectField(fieldId);
            }
        });

        // Save form
        document.getElementById('saveFormBtn').addEventListener('click', () => {
            this.saveForm();
        });

        // Preview form
        document.getElementById('previewBtn').addEventListener('click', () => {
            this.previewForm();
        });
    }

    addFieldToWorkspace(type) {
        const fieldData = {
            id: this.fieldIdCounter++,
            type: type,
            label: this.getDefaultLabel(type),
            required: false,
            placeholder: '',
            options: type === 'radio' || type === 'checkbox' || type === 'select' ? ['Option 1', 'Option 2'] : null
        };

        this.formFields.push(fieldData);
        this.renderWorkspace();
    }

    getDefaultLabel(type) {
        const labels = {
            text: 'Nouveau champ texte',
            textarea: 'Nouvelle zone de texte',
            email: 'Adresse e-mail',
            select: 'Liste déroulante',
            radio: 'Choix unique',
            checkbox: 'Choix multiple',
            date: 'Date',
            file: 'Fichier'
        };
        return labels[type] || 'Nouveau champ';
    }

    renderWorkspace() {
        const workspace = document.getElementById('workspace');

        if (this.formFields.length === 0) {
            workspace.innerHTML = `
                <div class="workspace__empty">
                    <i class="fas fa-mouse-pointer"></i>
                    <p>Glissez des éléments ici pour construire votre formulaire</p>
                </div>
            `;
            return;
        }

        workspace.innerHTML = this.formFields.map(field => this.renderFormField(field)).join('');
    }

    renderFormField(field) {
        const isSelected = this.selectedField === field.id ? 'selected' : '';
        let fieldHTML = '';

        switch (field.type) {
            case 'text':
            case 'email':
                fieldHTML = `<input type="${field.type}" class="form-control" placeholder="${field.placeholder}" disabled>`;
                break;
            case 'textarea':
                fieldHTML = `<textarea class="form-control" rows="3" placeholder="${field.placeholder}" disabled></textarea>`;
                break;
            case 'select':
                fieldHTML = `
                    <select class="form-control" disabled>
                        ${field.options.map(option => `<option>${option}</option>`).join('')}
                    </select>
                `;
                break;
            case 'radio':
                fieldHTML = `
                    <div class="radio-group">
                        ${field.options.map(option => `
                            <label class="radio-label">
                                <input type="radio" name="field_${field.id}" disabled>
                                <span class="radio-custom"></span>
                                ${option}
                            </label>
                        `).join('')}
                    </div>
                `;
                break;
            case 'checkbox':
                fieldHTML = `
                    <div class="checkbox-group">
                        ${field.options.map(option => `
                            <label class="checkbox-label">
                                <input type="checkbox" disabled>
                                ${option}
                            </label>
                        `).join('')}
                    </div>
                `;
                break;
            case 'date':
                fieldHTML = `<input type="date" class="form-control" disabled>`;
                break;
            case 'file':
                fieldHTML = `<input type="file" class="form-control" disabled>`;
                break;
        }

        return `
            <div class="form-field ${isSelected}" data-field-id="${field.id}">
                <div class="form-group">
                    <label class="form-label">
                        ${field.label} ${field.required ? '*' : ''}
                    </label>
                    ${fieldHTML}
                </div>
                <div class="field-actions" style="margin-top: 8px; display: flex; gap: 8px;">
                    <button class="btn btn--sm btn--outline" onclick="app.deleteField(${field.id})">
                        <i class="fas fa-trash"></i>
                    </button>
                    <button class="btn btn--sm btn--outline" onclick="app.duplicateField(${field.id})">
                        <i class="fas fa-copy"></i>
                    </button>
                </div>
            </div>
        `;
    }

    selectField(fieldId) {
        this.selectedField = fieldId;
        this.renderWorkspace();
        this.renderPropertiesPanel();
    }

    renderPropertiesPanel() {
        const panel = document.querySelector('.properties__content');

        if (!this.selectedField) {
            panel.innerHTML = '<p class="properties__empty">Sélectionnez un champ pour éditer ses propriétés</p>';
            return;
        }

        const field = this.formFields.find(f => f.id === this.selectedField);
        if (!field) return;

        let optionsHTML = '';
        if (field.options) {
            optionsHTML = `
                <div class="form-group">
                    <label class="form-label">Options</label>
                    <textarea class="form-control" id="fieldOptions" rows="3">${field.options.join('\n')}</textarea>
                    <small class="form-text">Une option par ligne</small>
                </div>
            `;
        }

        panel.innerHTML = `
            <div class="form-group">
                <label class="form-label">Label</label>
                <input type="text" class="form-control" id="fieldLabel" value="${field.label}">
            </div>
            <div class="form-group">
                <label class="form-label">Placeholder</label>
                <input type="text" class="form-control" id="fieldPlaceholder" value="${field.placeholder || ''}">
            </div>
            <div class="form-group">
                <label class="checkbox-label">
                    <input type="checkbox" id="fieldRequired" ${field.required ? 'checked' : ''}>
                    Champ obligatoire
                </label>
            </div>
            ${optionsHTML}
            <button class="btn btn--primary btn--full-width" onclick="app.updateFieldProperties()">
                Mettre à jour
            </button>
        `;
    }

    updateFieldProperties() {
        if (!this.selectedField) return;

        const field = this.formFields.find(f => f.id === this.selectedField);
        if (!field) return;

        field.label = document.getElementById('fieldLabel').value;
        field.placeholder = document.getElementById('fieldPlaceholder').value;
        field.required = document.getElementById('fieldRequired').checked;

        if (field.options) {
            const optionsText = document.getElementById('fieldOptions').value;
            field.options = optionsText.split('\n').filter(option => option.trim());
        }

        this.renderWorkspace();
    }

    deleteField(fieldId) {
        this.formFields = this.formFields.filter(f => f.id !== fieldId);
        if (this.selectedField === fieldId) {
            this.selectedField = null;
        }
        this.renderWorkspace();
        this.renderPropertiesPanel();
    }

    duplicateField(fieldId) {
        const field = this.formFields.find(f => f.id === fieldId);
        if (!field) return;

        const newField = {
            ...field,
            id: this.fieldIdCounter++,
            label: field.label + ' (copie)'
        };

        this.formFields.push(newField);
        this.renderWorkspace();
    }

    saveForm() {
        const title = document.getElementById('formTitle').value;
        const description = document.getElementById('formDescription').value;

        if (!title.trim()) {
            alert('Veuillez saisir un titre pour le formulaire');
            return;
        }

        if (this.formFields.length === 0) {
            alert('Veuillez ajouter au moins un champ au formulaire');
            return;
        }

        // Simulate saving
        alert(`Formulaire "${title}" sauvegardé avec succès!`);
        console.log('Form saved:', { title, description, fields: this.formFields });
    }

    previewForm() {
        // For demo, just switch to public form section
        this.navigateToSection('public');
    }

    // Dashboard
    setupDashboard() {
        // Dashboard is rendered when navigated to
    }

    renderFormsList() {
        const container = document.getElementById('formsList');
        container.innerHTML = this.data.forms.map(form => `
            <div class="form-card">
                <div class="form-card__header">
                    <h3 class="form-card__title">${form.title}</h3>
                    <span class="form-card__status form-card__status--${form.status}">
                        ${form.status === 'active' ? 'Actif' : 'Brouillon'}
                    </span>
                </div>
                <p class="form-card__description">${form.description}</p>
                <div class="form-card__stats">
                    <div class="form-card__stat">
                        <i class="fas fa-calendar"></i>
                        ${this.formatDate(form.created_at)}
                    </div>
                    <div class="form-card__stat">
                        <i class="fas fa-reply"></i>
                        ${form.responses} réponses
                    </div>
                </div>
                <div class="form-card__actions">
                    <button class="btn btn--sm btn--outline" onclick="app.editForm(${form.id})">
                        <i class="fas fa-edit"></i> Éditer
                    </button>
                    <button class="btn btn--sm btn--outline" onclick="app.viewResponses(${form.id})">
                        <i class="fas fa-chart-bar"></i> Réponses
                    </button>
                    <button class="btn btn--sm btn--outline" onclick="app.shareForm(${form.id})">
                        <i class="fas fa-share"></i> Partager
                    </button>
                    <button class="btn btn--sm btn--outline" onclick="app.duplicateForm(${form.id})">
                        <i class="fas fa-copy"></i> Dupliquer
                    </button>
                </div>
            </div>
        `).join('');
    }

    formatDate(dateString) {
        return new Date(dateString).toLocaleDateString('fr-FR');
    }

    editForm(formId) {
        // For demo, just go to builder
        this.navigateToSection('builder');
    }

    viewResponses(formId) {
        this.navigateToSection('analytics');
    }

    shareForm(formId) {
        const form = this.data.forms.find(f => f.id === formId);
        if (form) {
            const url = `${window.location.origin}/form/${form.id}`;
            navigator.clipboard.writeText(url).then(() => {
                alert(`Lien du formulaire copié: ${url}`);
            });
        }
    }

    duplicateForm(formId) {
        const form = this.data.forms.find(f => f.id === formId);
        if (form) {
            alert(`Formulaire "${form.title}" dupliqué avec succès!`);
        }
    }

    // Public Form
    setupPublicForm() {
        const form = document.getElementById('publicForm');
        form.addEventListener('submit', (e) => {
            e.preventDefault();
            this.submitPublicForm(form);
        });
    }

    submitPublicForm(form) {
        const formData = new FormData(form);
        const data = {};

        for (let [key, value] of formData.entries()) {
            data[key] = value;
        }

        // Simulate form submission
        console.log('Form submitted:', data);

        // Show success modal
        this.showModal('successModal');

        // Reset form
        form.reset();
    }

    // Analytics
    setupAnalytics() {
        // Analytics are rendered when navigated to
    }

    renderAnalytics() {
        this.renderResponsesTable();
        this.renderChart();
    }

    renderResponsesTable() {
        const tbody = document.getElementById('responsesTable');
        tbody.innerHTML = this.data.responses.map(response => `
            <tr>
                <td>${response.respondent}</td>
                <td>${response.email}</td>
                <td>
                    <span class="status status--${response.answers['3'] === 'Excellent' ? 'success' : 'info'}">
                        ${response.answers['3']}
                    </span>
                </td>
                <td>${response.answers['4'] ? response.answers['4'].substring(0, 50) + '...' : '-'}</td>
                <td>${this.formatDateTime(response.submitted_at)}</td>
            </tr>
        `).join('');
    }

    formatDateTime(dateString) {
        return new Date(dateString).toLocaleString('fr-FR');
    }

    renderChart() {
        const ctx = document.getElementById('ratingsChart').getContext('2d');

        // Count ratings
        const ratings = {};
        this.data.responses.forEach(response => {
            const rating = response.answers['3'];
            ratings[rating] = (ratings[rating] || 0) + 1;
        });

        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: Object.keys(ratings),
                datasets: [{
                    data: Object.values(ratings),
                    backgroundColor: [
                        '#1FB8CD',
                        '#FFC185',
                        '#B4413C',
                        '#ECEBD5',
                        '#5D878F'
                    ]
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    title: {
                        display: true,
                        text: 'Répartition des évaluations'
                    },
                    legend: {
                        position: 'bottom'
                    }
                }
            }
        });
    }

    // Modal Management
    setupModal() {
        document.getElementById('closeModal').addEventListener('click', () => {
            this.hideModal('successModal');
        });

        document.addEventListener('click', (e) => {
            if (e.target.classList.contains('modal__overlay')) {
                this.hideModal('successModal');
            }
        });
    }

    showModal(modalId) {
        document.getElementById(modalId).classList.remove('hidden');
    }

    hideModal(modalId) {
        document.getElementById(modalId).classList.add('hidden');
    }
}

// Initialize the application
const app = new FilamentFormsApp();*/
function formBuilderApp() {
    return {
        // État du formulaire
        form: {
            title: '',
            description: '',
            allow_multiple_responses: true,
            collect_email: false,
            require_login: false,
            closes_at: null,
            is_active: true
        },

        // Sections du formulaire
        sections: [],

        // Sélections
        selectedSection: null,
        selectedField: null,

        // États d'interface
        showPreview: false,
        saving: false,

        // Compteurs
        sectionCounter: 1,
        fieldCounter: 1,

        // Types de champs disponibles
        fieldTypes: [
            { type: 'text', label: 'Texte court', icon: '📝', description: 'Saisie de texte court' },
            { type: 'textarea', label: 'Texte long', icon: '📄', description: 'Saisie de texte long' },
            { type: 'email', label: 'Email', icon: '📧', description: 'Adresse e-mail' },
            { type: 'number', label: 'Nombre', icon: '🔢', description: 'Valeur numérique' },
            { type: 'date', label: 'Date', icon: '📅', description: 'Sélection de date' },
            { type: 'time', label: 'Heure', icon: '🕐', description: 'Sélection d\'heure' },
            { type: 'select', label: 'Liste déroulante', icon: '📋', description: 'Choix unique' },
            { type: 'radio', label: 'Boutons radio', icon: '⚪', description: 'Choix unique' },
            { type: 'checkbox', label: 'Cases à cocher', icon: '☑️', description: 'Choix multiple' },
            { type: 'file', label: 'Fichier', icon: '📎', description: 'Upload de fichier' }
        ],

        // Initialisation
        init() {
            // Ajouter une section par défaut
            if (this.sections.length === 0) {
                this.addSection();
            }
        },

        // Gestion des sections
        addSection() {
            const newSection = {
                id: `section_${this.sectionCounter++}`,
                title: '',
                description: '',
                fields: []
            };
            this.sections.push(newSection);
            this.selectSection(newSection.id);
        },

        selectSection(sectionId) {
            this.selectedSection = sectionId;
            this.selectedField = null;
        },

        duplicateSection(sectionIndex) {
            const original = this.sections[sectionIndex];
            const duplicate = {
                id: `section_${this.sectionCounter++}`,
                title: original.title + ' (Copie)',
                description: original.description,
                fields: original.fields.map(field => ({
                    ...field,
                    id: `field_${this.fieldCounter++}`
                }))
            };
            this.sections.splice(sectionIndex + 1, 0, duplicate);
        },

        deleteSection(sectionIndex) {
            if (this.sections.length > 1) {
                const section = this.sections[sectionIndex];
                if (this.selectedSection === section.id) {
                    this.selectedSection = null;
                }
                this.sections.splice(sectionIndex, 1);
            }
        },

        // Gestion des champs
        selectField(fieldId) {
            this.selectedField = fieldId;
            this.selectedSection = null;
        },

        addField(sectionIndex, fieldType) {
            const newField = {
                id: `field_${this.fieldCounter++}`,
                type: fieldType.type,
                label: '',
                placeholder: '',
                help_text: '',
                required: false,
                options: ['select', 'radio', 'checkbox'].includes(fieldType.type) ? ['Option 1'] : null
            };

            this.sections[sectionIndex].fields.push(newField);
            this.selectField(newField.id);
        },

        duplicateField(sectionIndex, fieldIndex) {
            const original = this.sections[sectionIndex].fields[fieldIndex];
            const duplicate = {
                ...original,
                id: `field_${this.fieldCounter++}`,
                label: original.label + ' (Copie)'
            };
            this.sections[sectionIndex].fields.splice(fieldIndex + 1, 0, duplicate);
        },

        deleteField(sectionIndex, fieldIndex) {
            const field = this.sections[sectionIndex].fields[fieldIndex];
            if (this.selectedField === field.id) {
                this.selectedField = null;
            }
            this.sections[sectionIndex].fields.splice(fieldIndex, 1);
        },

        updateFieldType(field) {
            // Réinitialiser les options selon le type
            if (['select', 'radio', 'checkbox'].includes(field.type)) {
                if (!field.options) {
                    field.options = ['Option 1'];
                }
            } else {
                field.options = null;
            }
            this.saveForm();
        },

        addFieldOption(field) {
            if (!field.options) {
                field.options = [];
            }
            field.options.push(`Option ${field.options.length + 1}`);
            this.saveForm();
        },

        removeFieldOption(field, optionIndex) {
            if (field.options && field.options.length > 1) {
                field.options.splice(optionIndex, 1);
                this.saveForm();
            }
        },

        // Drag & Drop
        dragStart(event, fieldType) {
            event.dataTransfer.setData('fieldType', JSON.stringify(fieldType));
        },

        handleDragOver(event) {
            event.preventDefault();
            event.dataTransfer.dropEffect = 'copy';
        },

        handleDrop(event) {
            event.preventDefault();
            // Si aucune section, en créer une
            if (this.sections.length === 0) {
                this.addSection();
            }
            // Ajouter à la dernière section
            const fieldType = JSON.parse(event.dataTransfer.getData('fieldType'));
            this.addField(this.sections.length - 1, fieldType);
        },

        handleFieldDrop(event, sectionIndex) {
            event.preventDefault();
            event.stopPropagation();
            const fieldType = JSON.parse(event.dataTransfer.getData('fieldType'));
            this.addField(sectionIndex, fieldType);
        },

        // Helpers
        getFieldIcon(type) {
            const fieldType = this.fieldTypes.find(ft => ft.type === type);
            return fieldType ? fieldType.icon : '❓';
        },

        renderFieldPreview(field, isPreview = false) {
            const label = field.label || 'Question sans titre';
            const required = field.required ? '<span style="color: red;">*</span>' : '';

            switch (field.type) {
                case 'text':
                case 'email':
                case 'number':
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    ${field.help_text ? `<p class="field-help">${field.help_text}</p>` : ''}
                                    <input type="${field.type}"
                                           placeholder="${field.placeholder || ''}"
                                           class="form-control"
                                           ${isPreview ? '' : 'disabled'} />
                                </div>
                            `;

                case 'textarea':
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    ${field.help_text ? `<p class="field-help">${field.help_text}</p>` : ''}
                                    <textarea class="form-control"
                                             placeholder="${field.placeholder || ''}"
                                             rows="4"
                                             ${isPreview ? '' : 'disabled'}></textarea>
                                </div>
                            `;

                case 'date':
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    <input type="date" class="form-control" ${isPreview ? '' : 'disabled'} />
                                </div>
                            `;

                case 'time':
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    <input type="time" class="form-control" ${isPreview ? '' : 'disabled'} />
                                </div>
                            `;

                case 'select':
                    const selectOptions = (field.options || ['Option 1']).map(opt => `<option>${opt}</option>`).join('');
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    <select class="form-control" ${isPreview ? '' : 'disabled'}>
                                        <option>Choisir une option</option>
                                        ${selectOptions}
                                    </select>
                                </div>
                            `;

                case 'radio':
                    const radioOptions = (field.options || ['Option 1']).map((opt, idx) => `
                                <div class="radio-option">
                                    <input type="radio" id="radio_${field.id}_${idx}" name="radio_${field.id}" ${isPreview ? '' : 'disabled'} />
                                    <label for="radio_${field.id}_${idx}">${opt}</label>
                                </div>
                            `).join('');
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    <div class="radio-group">
                                        ${radioOptions}
                                    </div>
                                </div>
                            `;

                case 'checkbox':
                    const checkboxOptions = (field.options || ['Option 1']).map((opt, idx) => `
                                <div class="checkbox-option">
                                    <input type="checkbox" id="checkbox_${field.id}_${idx}" ${isPreview ? '' : 'disabled'} />
                                    <label for="checkbox_${field.id}_${idx}">${opt}</label>
                                </div>
                            `).join('');
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    <div class="checkbox-group">
                                        ${checkboxOptions}
                                    </div>
                                </div>
                            `;

                case 'file':
                    return `
                                <div class="field-group">
                                    <label class="field-label">${label} ${required}</label>
                                    <input type="file" class="form-control" ${isPreview ? '' : 'disabled'} />
                                </div>
                            `;

                default:
                    return `<div class="field-group"><label>${label}</label><p>Type non supporté: ${field.type}</p></div>`;
            }
        },

        // Sauvegarde
        async saveForm() {
            this.saving = true;

            try {
                // Préparer les données pour FilamentPHP
                const fieldsDefinition = [];
                let fieldOrder = 0;

                this.sections.forEach(section => {
                    section.fields.forEach(field => {
                        fieldsDefinition.push({
                            id: field.id,
                            type: field.type,
                            label: field.label,
                            placeholder: field.placeholder,
                            help_text: field.help_text,
                            required: field.required,
                            options: field.options ? field.options.map(opt => ({
                                value: opt,
                                label: opt
                            })) : null,
                            section: section.id,
                            section_title: section.title,
                            section_description: section.description,
                            order: fieldOrder++
                        });
                    });
                });

                const formData = {
                    title: this.form.title || 'Formulaire sans titre',
                    description: this.form.description,
                    fields_definition: fieldsDefinition,
                    settings: {
                        allow_multiple_responses: this.form.allow_multiple_responses,
                        collect_email: this.form.collect_email,
                        require_login: this.form.require_login
                    },
                    is_active: this.form.is_active,
                    closes_at: this.form.closes_at
                };

                // Simulation de l'appel API
                console.log('Sauvegarde du formulaire:', formData);

                // Ici vous pouvez faire un appel AJAX vers votre endpoint FilamentPHP
                // await fetch('/api/forms', { method: 'POST', body: JSON.stringify(formData) });

                // Délai de simulation
                await new Promise(resolve => setTimeout(resolve, 1000));

            } catch (error) {
                console.error('Erreur lors de la sauvegarde:', error);
            } finally {
                this.saving = false;
            }
        }
    };
}
