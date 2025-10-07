<x-filament-panels::page>
<section>

    <div>
        <div x-data="formBuilderApp()" class="form-builder-container">
            <!-- Header avec navigation -->
            <div class="builder-header">
                <div class="header-left">
                    <div class="form-title-input">
                        <input
                            type="text"
                            x-model="form.title"
                            placeholder="Titre du formulaire sans titre"
                            class="title-input"
                            @blur="saveForm"
                        />
                        <input
                            type="text"
                            x-model="form.description"
                            placeholder="Description du formulaire"
                            class="description-input"
                            @blur="saveForm"
                        />
                    </div>
                </div>

                <div class="header-actions">
                    <button
                        class="btn-preview"
                        @click="showPreview = true"
                        :disabled="sections.length === 0"
                    >
                        <x-heroicon-o-eye class="w-4 h-4" />
                        Aperçu
                    </button>

                    <button
                        class="btn-save"
                        @click="saveForm"
                        :class="{ 'saving': saving }"
                    >
                        <x-heroicon-o-check class="w-4 h-4" x-show="!saving" />
                        <x-heroicon-o-arrow-path class="w-4 h-4 animate-spin" x-show="saving" />
                        <span x-text="saving ? 'Enregistrement...' : 'Enregistrer'"></span>
                    </button>
                </div>
            </div>

            <div class="builder-layout">
                <!-- Sidebar avec types de champs -->
                <div class="builder-sidebar">
                    <div class="sidebar-header">
                        <h3 class="sidebar-title">Types de champs</h3>
                    </div>

                    <div class="field-types">
                        <template x-for="fieldType in fieldTypes" :key="fieldType.type">
                            <div
                                class="field-type"
                                draggable="true"
                                @dragstart="dragStart($event, fieldType)"
                            >
                                <div class="field-type__icon" x-text="fieldType.icon"></div>
                                <div class="field-type__content">
                                    <h4 x-text="fieldType.label"></h4>
                                    <p x-text="fieldType.description"></p>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Zone de construction principale -->
                <div class="builder-main">
                    <div class="workspace"
                         @drop="handleDrop($event)"
                         @dragover.prevent="handleDragOver($event)">

                        <!-- État vide -->
                        <div x-show="sections.length === 0" class="workspace-empty">
                            <x-heroicon-o-document-text class="empty-icon" />
                            <h3>Commencez à créer votre formulaire</h3>
                            <p>Glissez des champs depuis la barre latérale ou ajoutez une section</p>
                            <button
                                class="btn-add-section"
                                @click="addSection()"
                            >
                                <x-heroicon-o-plus class="w-4 h-4" />
                                Ajouter une section
                            </button>
                        </div>

                        <!-- Sections et champs -->
                        <template x-for="(section, sectionIndex) in sections" :key="section.id">
                            <div class="form-section" :class="{ 'selected': selectedSection === section.id }">
                                <!-- En-tête de section -->
                                <div class="section-header" @click="selectSection(section.id)">
                                    <div class="section-info">
                                        <input
                                            type="text"
                                            x-model="section.title"
                                            placeholder="Titre de la section"
                                            class="section-title-input"
                                            @blur="saveForm"
                                        />
                                        <input
                                            type="text"
                                            x-model="section.description"
                                            placeholder="Description de la section (optionnelle)"
                                            class="section-description-input"
                                            @blur="saveForm"
                                        />
                                    </div>

                                    <div class="section-actions">
                                        <button
                                            @click.stop="duplicateSection(sectionIndex)"
                                            class="action-btn"
                                            title="Dupliquer la section"
                                        >
                                            <x-heroicon-o-document-duplicate class="w-4 h-4" />
                                        </button>
                                        <button
                                            @click.stop="deleteSection(sectionIndex)"
                                            class="action-btn danger"
                                            title="Supprimer la section"
                                            x-show="sections.length > 1"
                                        >
                                            <x-heroicon-o-trash class="w-4 h-4" />
                                        </button>
                                    </div>
                                </div>

                                <!-- Zone de drop pour les champs -->
                                <div class="section-fields"
                                     @drop="handleFieldDrop($event, sectionIndex)"
                                     @dragover.prevent>

                                    <!-- Champs de la section -->
                                    <template x-for="(field, fieldIndex) in section.fields" :key="field.id">
                                        <div class="form-field"
                                             :class="{ 'selected': selectedField === field.id }"
                                             @click="selectField(field.id)">

                                            <div class="field-header">
                                                <div class="field-icon" x-text="getFieldIcon(field.type)"></div>
                                                <div class="field-label">
                                                    <span x-text="field.label || 'Question sans titre'"></span>
                                                    <span x-show="field.required" class="required-indicator">*</span>
                                                </div>
                                                <div class="field-actions">
                                                    <button
                                                        @click.stop="duplicateField(sectionIndex, fieldIndex)"
                                                        class="action-btn"
                                                        title="Dupliquer"
                                                    >
                                                        <x-heroicon-o-document-duplicate class="w-4 h-4" />
                                                    </button>
                                                    <button
                                                        @click.stop="deleteField(sectionIndex, fieldIndex)"
                                                        class="action-btn danger"
                                                        title="Supprimer"
                                                    >
                                                        <x-heroicon-o-trash class="w-4 h-4" />
                                                    </button>
                                                </div>
                                            </div>

                                            <!-- Aperçu du champ -->
                                            <div class="field-preview">
                                                <div x-html="renderFieldPreview(field)"></div>
                                            </div>
                                        </div>
                                    </template>

                                    <!-- Zone d'ajout de champs -->
                                    <div x-show="section.fields.length === 0" class="section-empty">
                                        <p>Glissez des champs ici</p>
                                    </div>
                                </div>

                                <!-- Bouton d'ajout de section -->
                                <div class="section-add-button" x-show="sectionIndex === sections.length - 1">
                                    <button
                                        class="btn-add-section-inline"
                                        @click="addSection()"
                                    >
                                        <x-heroicon-o-plus class="w-4 h-4" />
                                        Ajouter une section
                                    </button>
                                </div>
                            </div>
                        </template>
                    </div>
                </div>

                <!-- Panel des propriétés -->
                <div class="builder-properties">
                    <div class="properties-header">
                        <h3>Propriétés</h3>
                    </div>

                    <div class="properties-content">
                        <!-- Propriétés du formulaire -->
                        <div x-show="!selectedField && !selectedSection" class="properties-form">
                            <h4>Paramètres du formulaire</h4>

                            <div class="form-group">
                                <label>Autoriser plusieurs réponses</label>
                                <input
                                    type="checkbox"
                                    x-model="form.allow_multiple_responses"
                                    @change="saveForm"
                                />
                            </div>

                            <div class="form-group">
                                <label>Collecter l'email</label>
                                <input
                                    type="checkbox"
                                    x-model="form.collect_email"
                                    @change="saveForm"
                                />
                            </div>

                            <div class="form-group">
                                <label>Connexion requise</label>
                                <input
                                    type="checkbox"
                                    x-model="form.require_login"
                                    @change="saveForm"
                                />
                            </div>

                            <div class="form-group">
                                <label>Date de fermeture</label>
                                <input
                                    type="datetime-local"
                                    x-model="form.closes_at"
                                    @change="saveForm"
                                />
                            </div>
                        </div>

                        <!-- Propriétés de section -->
                        <div x-show="selectedSection && !selectedField" class="properties-section">
                            <template x-for="section in sections" :key="section.id">
                                <div x-show="selectedSection === section.id">
                                    <h4>Paramètres de la section</h4>

                                    <div class="form-group">
                                        <label>Titre</label>
                                        <input
                                            type="text"
                                            x-model="section.title"
                                            @blur="saveForm"
                                            class="form-control"
                                        />
                                    </div>

                                    <div class="form-group">
                                        <label>Description</label>
                                        <textarea
                                            x-model="section.description"
                                            @blur="saveForm"
                                            class="form-control"
                                            rows="3"
                                        ></textarea>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <!-- Propriétés de champ -->
                        <div x-show="selectedField" class="properties-field">
                            <template x-for="section in sections" :key="section.id">
                                <template x-for="field in section.fields" :key="field.id">
                                    <div x-show="selectedField === field.id">
                                        <h4>Propriétés du champ</h4>

                                        <div class="form-group">
                                            <label>Type</label>
                                            <select
                                                x-model="field.type"
                                                @change="updateFieldType(field)"
                                                class="form-control"
                                            >
                                                <template x-for="type in fieldTypes" :key="type.type">
                                                    <option
                                                        :value="type.type"
                                                        x-text="`${type.icon} ${type.label}`"
                                                    ></option>
                                                </template>
                                            </select>
                                        </div>

                                        <div class="form-group">
                                            <label>Question</label>
                                            <input
                                                type="text"
                                                x-model="field.label"
                                                @blur="saveForm"
                                                class="form-control"
                                                placeholder="Votre question"
                                            />
                                        </div>

                                        <div class="form-group"
                                             x-show="['text', 'textarea', 'email'].includes(field.type)">
                                            <label>Texte d'aide</label>
                                            <input
                                                type="text"
                                                x-model="field.help_text"
                                                @blur="saveForm"
                                                class="form-control"
                                                placeholder="Texte d'aide (optionnel)"
                                            />
                                        </div>

                                        <div class="form-group"
                                             x-show="['text', 'textarea', 'email'].includes(field.type)">
                                            <label>Placeholder</label>
                                            <input
                                                type="text"
                                                x-model="field.placeholder"
                                                @blur="saveForm"
                                                class="form-control"
                                                placeholder="Texte d'exemple"
                                            />
                                        </div>

                                        <div class="form-group">
                                            <label>
                                                <input
                                                    type="checkbox"
                                                    x-model="field.required"
                                                    @change="saveForm"
                                                />
                                                Obligatoire
                                            </label>
                                        </div>

                                        <!-- Options pour select, radio, checkbox -->
                                        <div x-show="['select', 'radio', 'checkbox'].includes(field.type)"
                                             class="form-group">
                                            <label>Options</label>
                                            <div class="field-options">
                                                <template x-for="(option, optionIndex) in (field.options || [])"
                                                          :key="optionIndex">
                                                    <div class="option-row">
                                                        <input
                                                            type="text"
                                                            x-model="field.options[optionIndex]"
                                                            @blur="saveForm"
                                                            class="form-control"
                                                            placeholder="Option"
                                                        />
                                                        <button
                                                            @click="removeFieldOption(field, optionIndex)"
                                                            class="btn-remove-option"
                                                            type="button"
                                                        >
                                                            <x-heroicon-o-x-mark class="w-4 h-4" />
                                                        </button>
                                                    </div>
                                                </template>
                                                <button
                                                    @click="addFieldOption(field)"
                                                    class="btn-add-option"
                                                    type="button"
                                                >
                                                    <x-heroicon-o-plus class="w-4 h-4" />
                                                    Ajouter une option
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                </template>
                            </template>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Modal de prévisualisation -->
            <div x-show="showPreview"
                 class="modal-overlay"
                 @click.self="showPreview = false"
                 x-transition>
                <div class="modal-content form-preview-modal">
                    <div class="modal-header">
                        <h3>Aperçu du formulaire</h3>
                        <button @click="showPreview = false" class="modal-close">
                            <x-heroicon-o-x-mark class="w-6 h-6" />
                        </button>
                    </div>

                    <div class="modal-body">
                        <div class="form-preview">
                            <div class="form-header">
                                <h2 x-text="form.title || 'Formulaire sans titre'"></h2>
                                <p x-show="form.description" x-text="form.description"></p>
                            </div>

                            <template x-for="section in sections" :key="section.id">
                                <div class="preview-section">
                                    <div x-show="section.title || section.description" class="section-header">
                                        <h3 x-show="section.title" x-text="section.title"></h3>
                                        <p x-show="section.description" x-text="section.description"></p>
                                    </div>

                                    <template x-for="field in section.fields" :key="field.id">
                                        <div class="preview-field">
                                            <div x-html="renderFieldPreview(field, true)"></div>
                                        </div>
                                    </template>
                                </div>
                            </template>

                            <div class="form-actions">
                                <button class="btn btn--primary" disabled>Envoyer</button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


{{--                @script--}}
        <script>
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
        </script>
{{--                @endscript--}}

    </div>
</section>
</x-filament-panels::page>


