# A corriger

- Condition d'utilisation sur le model user
- Il reste aussi a ajouter les types saes aux saes
- évènements organisés par les structures
- type de livrable a imposer a l'entrepreneur ou non
- revoir les disks de mes fileUpload


-[ ] Urgent, n'associer aucun formulaire a un programme
-[ ] C'est l'entrepreneur qui est accompagné et non le projet
-[ ] Lorsqu'il choisit un programme, il doit remplir le formulaire du programme (ou soit charger le formulaire existant)

- Les documents blogs, entrepreneur et documents sae, meilleur structure a respecter

- Après inscription, il faut faire une demande. Ensuite remplir le formulaire d'accompagnement. ou soit faire 

# 03/10/2025

- [x] Faire une table de notation des entrepreneurs lors de la lecture des demandes
- [x] revoir les forms et les formsresponses

# 08/10/2025
- [x] Vue de notation,

- # 09/10/2025
- [x] Tables des livrables côté Sae et coach, juste les icones de documents et 
- [x] Ajouté un select pour les types de saes pour le choix du type de sae lors de la création des saes en question,
- [x] Améliorer les perfs côte requête et retirer les duplications de requête
- [x] Ajouter la logique pour la modifiaction des profils
- [x] faire la maj de filament vers la version 4.1

# Faire
- [ ] la page de lecture des documents,
- [ ] Panel admin
- [x] Créer une route qui va me créer l'afdmin en prod
- [ ] Déployer le formulaire quand une demande est envoyé
- [ ] Revoir les kpis tableau sae
- [x] Ajout page de modification des infos du saes
- [x] Créer des pages d'erreu, 403, 404, 500 
- [ ] Revoir les affichages des données séparément côté de tous les panels (Fors, formsresponse, Accompagements Actifs)
- [x] afficher les users côté saes et permettre la désactivation et implémenter la logique pour retourner le responsable actuelle d'une structure et une page pour afficher les sats d'un sae
- [ ] Doit faire des enums pour etape de projet
- [ ] Infolist pour page de vue accompagnement actif
- [ ] Désactiver bouton joindre livrable s'il n'as pas accompagnement ou n'est accepté null part
- [ ] Revoir qui a accès aux panels quand toutes les migrations côté serveur seront faites

- [ ] Faire une table setting pour les paramètres des dashboard avece le polymorphysme. Surtout pour le polling du database
- [ ] Faire du scoping pour des trucs comme : ->where('type_user_id', '=', TypeUser::whereLibelle(TypeUserEnum::Coach)->first()?->id);
