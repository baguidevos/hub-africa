
    <div x-data="formulaire" class="p-6 space-y-4">
        <div class="grid grid-cols-2 gap-4">
            <input type="text" x-model="titre_formulaire" placeholder="Titre du formulaire" class="border p-2 w-full">
            <div>
                <label><input type="checkbox" x-model="a_image"> Ajouter une image</label><br>
                <label><input type="checkbox" x-model="a_des_fichiers"> Ajouter des fichiers téléchargeables</label>
            </div>
        </div>

        <div class="grid grid-cols-2 gap-4" x-show="a_image || a_des_fichiers">
            <input type="file" x-show="a_image" class="border p-2 w-full">
            <input type="file" x-show="a_des_fichiers" multiple class="border p-2 w-full">
        </div>

        <textarea x-model="description_formulaire" class="w-full border p-2" rows="4" placeholder="Description"></textarea>

        <template x-for="(champ, index) in champs" :key="index">
            <div class="border p-4 rounded space-y-2">
                <div class="grid grid-cols-2 gap-4">
                    <input x-model="champ.titre_question" type="text" class="border p-2 w-full"
                           placeholder="Intitulé de la question">
                    <select x-model="champ.type" class="border p-2 w-full">
                        <option value="text">Texte</option>
                        <option value="textarea">Zone de texte</option>
                        <option value="checkbox">Cases à cocher</option>
                        <option value="radio">Boutons radio</option>
                        <option value="select">Liste déroulante</option>
                    </select>
                </div>

                <input x-show="champ.type === 'text'" x-model="champ.response" type="text" class="border p-2 w-full">
                <textarea x-show="champ.type === 'textarea'" x-model="champ.response" class="border p-2 w-full"
                          rows="3"></textarea>

                <template x-if="['checkbox', 'radio', 'select'].includes(champ.type)">
                    <div>
                        <template x-for="(opt, optIndex) in champ.options" :key="optIndex">
                            <div class="flex gap-2 items-center mb-1">
                                <input type="text" x-model="champ.options[optIndex]" class="border p-1 flex-1"
                                       placeholder="Option">
                                <button type="button" @click="champ.options.splice(optIndex, 1)" class="text-red-500">X
                                </button>
                            </div>
                        </template>
                        <button type="button" @click="champ.options.push('')" class="text-blue-500">Ajouter une option
                        </button>
                    </div>
                </template>
            </div>
        </template>

        <button type="button" @click="champs.push({ titre_question: '', type: 'text', response: '', options: [] })"
                class="text-green-600">Ajouter une question
        </button>
    <button type="submit" wire:click="mutateFormDataBeforeCreate()">sou</button>
    </div>


    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('formulaire', () => ({
                titre_formulaire: '',
                a_image: false,
                ichiea_des_frs: false,
                description_formulaire: '',
                champs: [
                    {
                        titre_question: '',
                        type: 'text',
                        response: '',
                        options: []
                    }
                ]
            }));
        });
    </script>


