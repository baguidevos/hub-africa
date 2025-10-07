@php
    // use PhpOffice\PhpWord\IOFactory;

    $fileExtension = pathinfo(storage_path('app/private/' . $getState()), PATHINFO_EXTENSION);
    // $link2 = Storage::disk('local')->temporaryUrl($getState(), now()->addMinutes(30));
    $link2 = asset('storage/') . '/' . $getState();
    $link3 = Storage::disk('local')->url($getState());
    // $link2 = asset('private/'.$getState());
    $url = urlencode($link2);
    // dump($link2);

@endphp

<x-dynamic-component :component="$getEntryWrapperView()" :entry="$entry">
    <div {{ $getExtraAttributeBag() }}>
        {{-- {{ $getState() }} --}}


        {{-- <iframe src="https://mozilla.github.io/pdf.js/web/viewer.html?file={{ $link2 }}"
        width="100%" height="500px"></iframe> --}}

        {{-- <iframe id="pdfViewer" width="100%" height="500px"></iframe> --}}

        @if ($fileExtension == 'pdf')
            <embed src="{{ $link2 }}" type="application/pdf" width="100%" height="800px" />
            <script src="{{ asset('js/pdfJs.js') }}"></script>
            {{-- <div id="pdf-container" style="width: 100%; height: 600px;"></div> --}}
            {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.min.js"></script> --}}
            {{-- <script>
                const url = '{{ $link2 }}'; // Remplace par ton chemin
                const container = document.getElementById('pdf-container');
                pdfjsLib.GlobalWorkerOptions.workerSrc = '{{ asset('js/pdfWorker.js') }}';
                // pdfjsLib.GlobalWorkerOptions.workerSrc = 'https://cdnjs.cloudflare.com/ajax/libs/pdf.js/2.6.347/pdf.worker.min.js';

                pdfjsLib.getDocument(url).promise.then(function(pdf) {
                    pdf.getPage(1).then(function(page) {
                        const scale = 1.5;
                        const viewport = page.getViewport({
                            scale: scale
                        });

                        const canvas = document.createElement('canvas');
                        const context = canvas.getContext('2d');
                        canvas.height = viewport.height;
                        canvas.width = viewport.width;

                        container.appendChild(canvas);

                        const renderContext = {
                            canvasContext: context,
                            viewport: viewport
                        };

                        page.render(renderContext);
                    });
                });
            </script> --}}
        @endif

        @if ($fileExtension == 'docx')
            {{-- <iframe src="https://docs.google.com/gview?url={{ $link2 }}&embedded=true" width="100%" height="600px"
                frameborder="0">
            </iframe>

            <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ $link2 }}"
                width="100%" height="600px" frameborder="0">
            </iframe> --}}


            {{-- {!! $content !!} --}}

            {{-- <iframe src="https://view.officeapps.live.com/op/embed.aspx?src={{ $link2 }}" width="100%" height="500px" frameborder="0"></iframe> --}}

            {{-- <div id="word-container" style="width: 100%; height: 600px;"></div>

             <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.4.2/mammoth.browser.min.js"></script>
             <script>
                 const url = '{{ $link2 }}'; // Lien direct vers ton fichier Word
                 const container = document.getElementById('word-container');

                 // Fonction pour charger un fichier Word depuis une URL
                 fetch(url)
                 .then(response => response.arrayBuffer())
                 .then(arrayBuffer => {
                    // Convertir le fichier Word en HTML avec Mammoth.js
                    mammoth.convertToHtml({
                        arrayBuffer: arrayBuffer
                        })
                        .then(function(result) {
                            container.innerHTML = result.value; // Insérer le HTML dans le conteneur
                            })
                            .catch(function(err) {
                                console.error("Erreur lors de la conversion : ", err);
                                });
                                })
                                .catch(function(err) {
                                    console.error("Erreur lors du chargement du fichier Word : ", err);
                                    });
                                </script> --}}

            <!--deux -->

            <script src="{{ asset('js/mammoth.js') }}"></script>
            <div id="loader" style="display: none; text-align: center; padding: 50px;">
                <div class="filament-loader"></div> <!-- Filament loader -->
            </div>
            <div id="word-container" style="width: 100%; height: 600px;"></div>

            {{-- <script src="https://cdnjs.cloudflare.com/ajax/libs/mammoth/1.4.2/mammoth.browser.min.js"></script> --}}
            <script>
                const url = '{{ $link2 }}'; // Lien direct vers ton fichier Word
                const container = document.getElementById('word-container');
                const loader = document.getElementById('loader'); // Loader

                // Afficher le loader
                loader.style.display = 'block';

                // Fonction pour charger un fichier Word depuis une URL
                fetch(url)
                    .then(response => response.arrayBuffer())
                    .then(arrayBuffer => {
                        // Convertir le fichier Word en HTML avec Mammoth.js
                        mammoth.convertToHtml({
                                arrayBuffer: arrayBuffer
                            })
                            .then(function(result) {
                                // Cacher le loader
                                loader.style.display = 'none';
                                container.innerHTML = result.value; // Insérer le HTML dans le conteneur
                                // Appliquer des styles supplémentaires (si besoin)
                                styleElements();
                            })
                            .catch(function(err) {
                                loader.style.display = 'none';
                                console.error("Erreur lors de la conversion : ", err);
                            });
                    })
                    .catch(function(err) {
                        loader.style.display = 'none';
                        console.error("Erreur lors du chargement du fichier Word : ", err);
                    });

                // Fonction pour ajouter des styles personnalisés, notamment pour les tableaux
                // function styleTables() {
                //     const tables = container.querySelectorAll('table');
                //     tables.forEach(table => {
                //         table.style.width = '100%';
                //         table.style.borderCollapse = 'collapse';
                //         const rows = table.querySelectorAll('tr');
                //         rows.forEach(row => {
                //             row.style.borderBottom = '1px solid #ccc';
                //         });
                //         const cells = table.querySelectorAll('td, th');
                //         cells.forEach(cell => {
                //             cell.style.padding = '8px';
                //             cell.style.border = '1px solid #ccc';
                //         });
                //     });
                // }
                // function styleElements() {
                //     // Titres
                //     const headers = container.querySelectorAll('h1, h2, h3, h4, h5, h6');
                //     headers.forEach(header => {
                //         header.style.fontWeight = '700';
                //         header.style.marginTop = '1.5rem';
                //         header.style.marginBottom = '0.75rem';
                //         header.style.lineHeight = '1.25';
                //     });

                //     // Listes à puces
                //     const ul = container.querySelectorAll('ul');
                //     ul.forEach(list => {
                //         list.style.paddingLeft = '1.5rem';
                //         list.style.marginBottom = '1rem';
                //         list.style.listStyleType = 'disc';
                //         list.style.listStylePosition = 'inside';
                //     });

                //     // Listes numérotées
                //     const ol = container.querySelectorAll('ol');
                //     ol.forEach(list => {
                //         list.style.paddingLeft = '1.5rem';
                //         list.style.marginBottom = '1rem';
                //         list.style.listStyleType = 'decimal';
                //         list.style.listStylePosition = 'inside';
                //     });

                //     // Tableaux
                //     const tables = container.querySelectorAll('table');
                //     tables.forEach(table => {
                //         table.style.borderCollapse = 'collapse';
                //         table.style.border = '1px solid #D1D5DB';
                //         table.style.width = '100%';
                //         table.style.marginBottom = '1rem';
                //     });

                //     const thTd = container.querySelectorAll('th, td');
                //     thTd.forEach(cell => {
                //         cell.style.border = '1px solid #D1D5DB';
                //         cell.style.padding = '0.5rem';
                //         cell.style.textAlign = 'left';
                //         cell.style.verticalAlign = 'top';
                //     });

                //     const thead = container.querySelectorAll('thead');
                //     thead.forEach(header => {
                //         header.style.backgroundColor = '#F3F4F6';
                //     });

                //     // Liens
                //     const links = container.querySelectorAll('a');
                //     links.forEach(link => {
                //         link.style.color = '#2563EB';
                //         link.style.textDecoration = 'underline';
                //     });

                //     links.forEach(link => {
                //         link.addEventListener('mouseover', () => {
                //             link.style.color = '#1E40AF';
                //         });
                //     });

                //     // Style du texte
                //     const strongEm = container.querySelectorAll('strong, b');
                //     strongEm.forEach(el => el.style.fontWeight = '600');

                //     const em = container.querySelectorAll('em, i');
                //     em.forEach(el => el.style.fontStyle = 'italic');

                //     const u = container.querySelectorAll('u');
                //     u.forEach(el => el.style.textDecoration = 'underline');

                //     const strike = container.querySelectorAll('s, strike');
                //     strike.forEach(el => el.style.textDecoration = 'line-through');

                //     const sup = container.querySelectorAll('sup');
                //     sup.forEach(el => {
                //         el.style.verticalAlign = 'super';
                //         el.style.fontSize = '0.75rem';
                //     });

                //     const sub = container.querySelectorAll('sub');
                //     sub.forEach(el => {
                //         el.style.verticalAlign = 'sub';
                //         el.style.fontSize = '0.75rem';
                //     });

                //     // Sauts de ligne
                //     const brs = container.querySelectorAll('br');
                //     brs.forEach(br => br.style.marginBottom = '0.5rem');

                //     // Paragraphes issus des textboxes
                //     const p = container.querySelectorAll('p.textbox-content');
                //     p.forEach(paragraph => {
                //         paragraph.style.backgroundColor = '#F9FAFB';
                //         paragraph.style.border = '1px solid #E5E7EB';
                //         paragraph.style.padding = '0.75rem';
                //         paragraph.style.borderRadius = '0.375rem';
                //         paragraph.style.marginBottom = '1rem';
                //     });

                //     // Images
                //     const images = container.querySelectorAll('img');
                //     images.forEach(img => {
                //         img.style.maxWidth = '100%';
                //         img.style.height = 'auto';
                //         img.style.marginTop = '1rem';
                //         img.style.marginBottom = '1rem';
                //     });

                //     // Notes et commentaires
                //     const footnotes = container.querySelectorAll('.footnote, .endnote');
                //     footnotes.forEach(note => {
                //         note.style.fontSize = '0.75rem';
                //         note.style.color = '#6B7280';
                //         note.style.fontStyle = 'italic';
                //     });

                //     const comments = container.querySelectorAll('.comment');
                //     comments.forEach(comment => {
                //         comment.style.fontSize = '0.875rem';
                //         comment.style.backgroundColor = '#FEF3C7';
                //         comment.style.border = '1px solid #FDE68A';
                //         comment.style.padding = '0.5rem';
                //         comment.style.borderRadius = '0.375rem';
                //     });
                // }

                function styleElements() {
                    // Titres
                    const headers = container.querySelectorAll('h1, h2, h3, h4, h5, h6');
                    headers.forEach(header => {
                        header.style.fontWeight = '700';
                        header.style.marginTop = '1.5rem';
                        header.style.marginBottom = '0.75rem';
                        header.style.lineHeight = '1.25';
                    });

                    // Listes à puces
                    const ul = container.querySelectorAll('ul');
                    ul.forEach(list => {
                        list.style.paddingLeft = '1.5rem';
                        list.style.marginBottom = '1rem';
                        list.style.listStyleType = 'disc';
                        list.style.listStylePosition = 'inside';
                    });

                    // Listes numérotées
                    const ol = container.querySelectorAll('ol');
                    ol.forEach(list => {
                        list.style.paddingLeft = '1.5rem';
                        list.style.marginBottom = '1rem';
                        list.style.listStyleType = 'decimal';
                        list.style.listStylePosition = 'inside';
                    });

                    // Tableaux
                    const tables = container.querySelectorAll('table');
                    tables.forEach(table => {
                        table.style.borderCollapse = 'collapse';
                        table.style.border = '1px solid #D1D5DB';
                        table.style.width = '100%';
                        table.style.marginBottom = '1rem';
                    });

                    const thTd = container.querySelectorAll('th, td');
                    thTd.forEach(cell => {
                        cell.style.border = '1px solid #D1D5DB';
                        cell.style.padding = '0.75rem'; // Augmenté pour plus d'espace dans les cellules
                        cell.style.textAlign = 'left';
                        cell.style.verticalAlign = 'top';
                    });

                    const thead = container.querySelectorAll('thead');
                    thead.forEach(header => {
                        header.style.backgroundColor = '#F3F4F6';
                    });

                    // Liens
                    const links = container.querySelectorAll('a');
                    links.forEach(link => {
                        link.style.color = '#2563EB';
                        link.style.textDecoration = 'underline';
                    });

                    links.forEach(link => {
                        link.addEventListener('mouseover', () => {
                            link.style.color = '#1E40AF';
                        });
                    });

                    // Style du texte
                    const strongEm = container.querySelectorAll('strong, b');
                    strongEm.forEach(el => el.style.fontWeight = '600');

                    const em = container.querySelectorAll('em, i');
                    em.forEach(el => el.style.fontStyle = 'italic');

                    const u = container.querySelectorAll('u');
                    u.forEach(el => el.style.textDecoration = 'underline');

                    const strike = container.querySelectorAll('s, strike');
                    strike.forEach(el => el.style.textDecoration = 'line-through');

                    const sup = container.querySelectorAll('sup');
                    sup.forEach(el => {
                        el.style.verticalAlign = 'super';
                        el.style.fontSize = '0.75rem';
                    });

                    const sub = container.querySelectorAll('sub');
                    sub.forEach(el => {
                        el.style.verticalAlign = 'sub';
                        el.style.fontSize = '0.75rem';
                    });

                    // Sauts de ligne
                    const brs = container.querySelectorAll('br');
                    brs.forEach(br => br.style.marginBottom = '0.5rem');

                    // Paragraphes issus des textboxes
                    const p = container.querySelectorAll('p.textbox-content');
                    p.forEach(paragraph => {
                        paragraph.style.backgroundColor = '#F9FAFB';
                        paragraph.style.border = '1px solid #E5E7EB';
                        paragraph.style.padding = '0.75rem';
                        paragraph.style.borderRadius = '0.375rem';
                        paragraph.style.marginBottom = '1rem';
                    });

                    // Images : Styles améliorés
                    const images = container.querySelectorAll('img');
                    images.forEach(img => {
                        img.style.maxWidth = '100%'; // Assure que l'image est responsive
                        img.style.height = 'auto'; // Maintient la proportion de l'image
                        img.style.marginTop = '1rem'; // Espacement avant l'image
                        img.style.marginBottom = '1rem'; // Espacement après l'image
                        img.style.display = 'block'; // Évite que l'image soit en ligne avec le texte
                        img.style.marginLeft = 'auto'; // Centrer l'image horizontalement
                        img.style.marginRight = 'auto'; // Centrer l'image horizontalement
                    });

                    // Notes et commentaires
                    const footnotes = container.querySelectorAll('.footnote, .endnote');
                    footnotes.forEach(note => {
                        note.style.fontSize = '0.75rem';
                        note.style.color = '#6B7280';
                        note.style.fontStyle = 'italic';
                    });

                    const comments = container.querySelectorAll('.comment');
                    comments.forEach(comment => {
                        comment.style.fontSize = '0.875rem';
                        comment.style.backgroundColor = '#FEF3C7';
                        comment.style.border = '1px solid #FDE68A';
                        comment.style.padding = '0.5rem';
                        comment.style.borderRadius = '0.375rem';
                    });
                }
            </script>

            <!-- Ajout d'un peu de style pour le loader Filament -->
            <style>
                .filament-loader {
                    border: 6px solid #f3f3f3;
                    border-top: 6px solid #3498db;
                    border-radius: 50%;
                    width: 40px;
                    height: 40px;
                    animation: spin 2s linear infinite;
                }

                @keyframes spin {
                    0% {
                        transform: rotate(0deg);
                    }

                    100% {
                        transform: rotate(360deg);
                    }
                }
            </style>
        @endif
    </div>






    {{-- <script>
    // Requête AJAX pour récupérer l'URL temporaire du fichier
    // fetch("{{ $link }}") // Remplacez 'filename' par le nom réel du fichier
        // .then(response => response.json())
        // // .then(data => {
        //     const iframe = document.getElementById('pdfViewer');
        //     iframe.src = `https://mozilla.github.io/pdf.js/web/viewer.html?file=${encodeURIComponent("{{ $link2 }}")}`;
        // })
        // .catch(error => console.error('Erreur:', error));
</script> --}}
</x-dynamic-component>
