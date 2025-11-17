# Architecture du Projet

Ce document détaille l'architecture générale du projet. Il contient deux sections principales :
1.  L'arborescence structurelle des fichiers du dossier `app`.
2.  La description conceptuelle des différents panels Filament et de leurs ressources.

---

## Arborescence des Fichiers (Dossier `app`)

```
Folder PATH listing for volume Local Disk
Volume serial number is 2A7E-352B
C:\USERS\BAGUI\HERD\FILAMENT\IYBASEEDPROJECT\APP
├───Actions
│   │   UserCreateAction.php
│   │
│   ├───ActiviteActions
│   │       ActiviteFormAction.php
│   │
│   ├───AdminActions
│   │       AdminFormAction.php
│   │
│   ├───PostCategorieActions
│   │       PostCategorieFormAction.php
│   │
│   ├───SaeActions
│   │       SaeFormAction.php
│   │
│   └───TagActions
│           TagFormAction.php
│
├───Enums
│   │   AdminEnum.php
│   │   EvenementStatusEnum.php
│   │   GenreEnum.php
│   │   NavigationGroup.php
│   │   NiveauAccompagnementEnum.php
│   │   PanelEnum.php
│   │   PostStatusEnum.php
│   │   StatutAccompagnementActifEnum.php
│   │   StatutDemandeEnum.php
│   │   TypeRessourceEnum.php
│   │   TypeUserEnum.php
│   │
│   └───Form
│           FormStatusEnum.php
│
├───Filament
│   ├───Admin
│   │   ├───Clusters
│   │   │   ├───Blog
│   │   │   │   │   BlogCluster.php
│   │   │   │   │
│   │   │   │   └───Resources
│   │   │   │       ├───PostCategories
│   │   │   │       │   │   PostCategoryResource.php
│   │   │   │       │   │
│   │   │   │       │   ├───Pages
│   │   │   │       │   │       CreatePostCategory.php
│   │   │   │       │   │       EditPostCategory.php
│   │   │   │       │   │       ListPostCategories.php
│   │   │   │       │   │
│   │   │   │       │   ├───Schemas
│   │   │   │       │   │       PostCategoryForm.php
│   │   │   │       │   │
│   │   │   │       │   └───Tables
│   │   │   │       │           PostCategoriesTable.php
│   │   │   │       │
│   │   │   │       ├───Posts
│   │   │   │       │   │   PostResource.php
│   │   │   │       │   │
│   │   │   │       │   ├───Pages
│   │   │   │       │   │       CreatePost.php
│   │   │   │       │   │       EditPost.php
│   │   │   │       │   │       ListPosts.php
│   │   │   │       │   │
│   │   │   │       │   ├───Schemas
│   │   │   │       │   │       PostForm.php
│   │   │   │       │   │
│   │   │   │       │   └───Tables
│   │   │   │       │           PostsTable.php
│   │   │   │       │
│   │   │   │       └───Tags
│   │   │   │           │   TagResource.php
│   │   │   │           │
│   │   │   │           ├───Pages
│   │   │   │           │       CreateTag.php
│   │   │   │           │       EditTag.php
│   │   │   │           │       ListTags.php
│   │   │   │           │
│   │   │   │           ├───Schemas
│   │   │   │           │       TagForm.php
│   │   │   │           │
│   │   │   │           └───Tables
│   │   │   │                   TagsTable.php
│   │   │   │
│   │   │   ├───Evenement
│   │   │   │   │   EvenementCluster.php
│   │   │   │   │
│   │   │   │   └───Resources
│   │   │   │       ├───Activites
│   │   │   │       │   │   ActiviteResource.php
│   │   │   │       │   │
│   │   │   │       │   ├───Pages
│   │   │   │       │   │       CreateActivite.php
│   │   │   │       │   │       EditActivite.php
│   │   │   │       │   │       ListActivites.php
│   │   │   │       │   │       ViewActivite.php
│   │   │   │       │   │
│   │   │   │       │   ├───Schemas
│   │   │   │       │   │       ActiviteForm.php
│   │   │   │       │   │       ActiviteInfolist.php
│   │   │   │       │   │
│   │   │   │       │   └───Tables
│   │   │   │       │           ActivitesTable.php
│   │   │   │       │
│   │   │   │       ├───Evenements
│   │   │   │       │   │   EvenementResource.php
│   │   │   │       │   │
│   │   │   │       │   ├───Pages
│   │   │   │       │   │       CreateEvenement.php
│   │   │   │       │   │       EditEvenement.php
│   │   │   │       │   │       ListEvenements.php
│   │   │   │       │   │       ViewEvenement.php
│   │   │   │       │   │
│   │   │   │       │   ├───RelationManagers
│   │   │   │       │   │       ActiviteRelationManager.php
│   │   │   │       │   │       ParticipantRelationManager.php
│   │   │   │       │   │
│   │   │   │       │   ├───Schemas
│   │   │   │       │   │       EvenementForm.php
│   │   │   │       │   │       EvenementInfolist.php
│   │   │   │       │   │
│   │   │   │       │   └───Tables
│   │   │   │       │           EvenementsTable.php
│   │   │   │       │
│   │   │   │       └───Participants
│   │   │   │           │   ParticipantResource.php
│   │   │   │           │
│   │   │   │           ├───Pages
│   │   │   │           │       CreateParticipant.php
│   │   │   │           │       EditParticipant.php
│   │   │   │           │       ListParticipants.php
│   │   │   │           │       ViewParticipant.php
│   │   │   │           │
│   │   │   │           ├───Schemas
│   │   │   │           │       ParticipantForm.php
│   │   │   │           │       ParticipantInfolist.php
│   │   │   │           │
│   │   │   │           └───Tables
│   │   │   │                   ParticipantsTable.php
│   │   │   │
│   │   │   ├───Profile
│   │   │   │   │   ProfileCluster.php
│   │   │   │   │
│   │   │   │   └───Pages
│   │   │   │           AutresInfos.php
│   │   │   │           Compte.php
│   │   │   │           MotDePasse.php
│   │   │   │
│   │   │   └───Projets
│   │   │       │   ProjetsCluster.php
│   │   │       │
│   │   │       ├───Pages
│   │   │       │       DashboardProjets.php
│   │   │       │
│   │   │       └───Widgets
│   │   │           └───Projets
│   │   │                   ProjetsParEtapeWidget.php
│   │   │                   ProjetsParSecteurWidget.php
│   │   │                   ProjetsQuickActionsWidget.php
│   │   │                   ProjetsStatsWidget.php
│   │   │
│   │   ├───Pages
│   │   ├───Resources
│   │   │   ├───AccompagnementActifs
│   │   │   │   │   AccompagnementActifResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateAccompagnementActif.php
│   │   │   │   │       EditAccompagnementActif.php
│   │   │   │   │       ListAccompagnementActifs.php
│   │   │   │   │       ViewAccompagnementActif.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       AccompagnementActifForm.php
│   │   │   │   │       AccompagnementActifInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           AccompagnementActifsTable.php
│   │   │   │
│   │   │   ├───Admins
│   │   │   │   │   AdminResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateAdmin.php
│   │   │   │   │       EditAdmin.php
│   │   │   │   │       ListAdmins.php
│   │   │   │   │       ViewAdmin.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       AdminForm.php
│   │   │   │   │       AdminInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           AdminsTable.php
│   │   │   │
│   │   │   ├───Cours
│   │   │   │   │   CourResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateCour.php
│   │   │   │   │       EditCour.php
│   │   │   │   │       ListCours.php
│   │   │   │   │       ViewCour.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       CourForm.php
│   │   │   │   │       CourInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           CoursTable.php
│   │   │   │
│   │   │   ├───DemandeAccompagnements
│   │   │   │   │   DemandeAccompagnementResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateDemandeAccompagnement.php
│   │   │   │   │       EditDemandeAccompagnement.php
│   │   │   │   │       ListDemandeAccompagnements.php
│   │   │   │   │       ViewDemandeAccompagnement.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       DemandeAccompagnementForm.php
│   │   │   │   │       DemandeAccompagnementInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           DemandeAccompagnementsTable.php
│   │   │   │
│   │   │   ├───DocumentsSaes
│   │   │   │   │   DocumentsSaeResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateDocumentsSae.php
│   │   │   │   │       EditDocumentsSae.php
│   │   │   │   │       ListDocumentsSaes.php
│   │   │   │   │       ViewDocumentsSae.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       DocumentsSaeForm.php
│   │   │   │   │       DocumentsSaeInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           DocumentsSaesTable.php
│   │   │   │
│   │   │   ├───Entrepreneurs
│   │   │   │   │   EntrepreneurResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateEntrepreneur.php
│   │   │   │   │       EditEntrepreneur.php
│   │   │   │   │       ListEntrepreneurs.php
│   │   │   │   │       ViewEntrepreneur.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       EntrepreneurForm.php
│   │   │   │   │       EntrepreneurInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           EntrepreneursTable.php
│   │   │   │
│   │   │   ├───LivrableProjets
│   │   │   │   │   LivrableProjetResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateLivrableProjet.php
│   │   │   │   │       EditLivrableProjet.php
│   │   │   │   │       ListLivrableProjets.php
│   │   │   │   │       ViewLivrableProjet.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       LivrableProjetForm.php
│   │   │   │   │       LivrableProjetInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           LivrableProjetsTable.php
│   │   │   │
│   │   │   ├───Notations
│   │   │   │   │   NotationResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateNotation.php
│   │   │   │   │       EditNotation.php
│   │   │   │   │       ListNotations.php
│   │   │   │   │       ViewNotation.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       NotationForm.php
│   │   │   │   │       NotationInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           NotationsTable.php
│   │   │   │
│   │   │   ├───ProgrammeAccompagnements
│   │   │   │   │   ProgrammeAccompagnementResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateProgrammeAccompagnement.php
│   │   │   │   │       EditProgrammeAccompagnement.php
│   │   │   │   │       ListProgrammeAccompagnements.php
│   │   │   │   │       ViewProgrammeAccompagnement.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       ProgrammeAccompagnementForm.php
│   │   │   │   │       ProgrammeAccompagnementInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           ProgrammeAccompagnementsTable.php
│   │   │   │
│   │   │   ├───Projets
│   │   │   │   │   ProjetResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateProjet.php
│   │   │   │   │       DetailLivrablesProjet.php
│   │   │   │   │       EditProjet.php
│   │   │   │   │       ListProjets.php
│   │   │   │   │       ViewProjet.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       ProjetForm.php
│   │   │   │   │       ProjetInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           ProjetsTable.php
│   │   │   │
│   │   │   ├───RessourceCours
│   │   │   │   │   RessourceCoursResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateRessourceCours.php
│   │   │   │   │       EditRessourceCours.php
│   │   │   │   │       ListRessourceCours.php
│   │   │   │   │       ViewRessourceCours.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       RessourceCoursForm.php
│   │   │   │   │       RessourceCoursInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           RessourceCoursTable.php
│   │   │   │
│   │   │   ├───Saes
│   │   │   │   │   SaeResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateSae.php
│   │   │   │   │       EditSae.php
│   │   │   │   │       ListSaes.php
│   │   │   │   │       ViewSae.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       SaeForm.php
│   │   │   │   │       SaeInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           SaesTable.php
│   │   │   │
│   │   │   ├───TypeDocumentSaes
│   │   │   │   │   TypeDocumentSaeResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateTypeDocumentSae.php
│   │   │   │   │       EditTypeDocumentSae.php
│   │   │   │   │       ListTypeDocumentSaes.php
│   │   │   │   │       ViewTypeDocumentSae.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       TypeDocumentSaeForm.php
│   │   │   │   │       TypeDocumentSaeInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           TypeDocumentSaesTable.php
│   │   │   │
│   │   │   ├───TypeLivrableEntrepreneurs
│   │   │   │   │   TypeLivrableEntrepreneurResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateTypeLivrableEntrepreneur.php
│   │   │   │   │       EditTypeLivrableEntrepreneur.php
│   │   │   │   │       ListTypeLivrableEntrepreneurs.php
│   │   │   │   │       ViewTypeLivrableEntrepreneur.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       TypeLivrableEntrepreneurForm.php
│   │   │   │   │       TypeLivrableEntrepreneurInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           TypeLivrableEntrepreneursTable.php
│   │   │   │
│   │   │   ├───TypeSaes
│   │   │   │   │   TypeSaeResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateTypeSae.php
│   │   │   │   │       EditTypeSae.php
│   │   │   │   │       ListTypeSaes.php
│   │   │   │   │       ViewTypeSae.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       TypeSaeForm.php
│   │   │   │   │       TypeSaeInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           TypeSaesTable.php
│   │   │   │
│   │   │   └───Users
│   │   │       │   UserResource.php
│   │   │       │
│   │   │       ├───Pages
│   │   │       │       CreateUser.php
│   │   │       │       EditUser.php
│   │   │       │       ListUsers.php
│   │   │       │       ViewUser.php
│   │   │       │
│   │   │       ├───Schemas
│   │   │       │       UserForm.php
│   │   │       │       UserInfolist.php
│   │   │       │
│   │   │       └───Tables
│   │   │               UsersTable.php
│   │   │
│   │   └───Widgets
│   │       │   OverviewStatsWidget.php
│   │       │   QuickActionsWidget.php
│   │       │   RecentActivityWidget.php
│   │       │
│   │       └───Projets
│   ├───Clusters
│   │   ├───Blog
│   │   │   │   BlogCluster.php
│   │   │   │
│   │   │   └───Resources
│   │   │       ├───PostCategories
│   │   │       │   │   PostCategoryResource.php
│   │   │       │   │
│   │   │       │   ├───Pages
│   │   │       │   │       CreatePostCategory.php
│   │   │       │   │       EditPostCategory.php
│   │   │       │   │       ListPostCategories.php
│   │   │       │   │
│   │   │       │   ├───Schemas
│   │   │       │   │       PostCategoryForm.php
│   │   │       │   │
│   │   │       │   └───Tables
│   │   │       │           PostCategoriesTable.php
│   │   │       │
│   │   │       ├───Posts
│   │   │       │   │   PostResource.php
│   │   │       │   │
│   │   │       │   ├───Pages
│   │   │       │   │       CreatePost.php
│   │   │       │   │       EditPost.php
│   │   │       │   │       ListPosts.php
│   │   │       │   │
│   │   │       │   ├───Schemas
│   │   │       │   │       PostForm.php
│   │   │       │   │
│   │   │       │   └───Tables
│   │   │       │           PostsTable.php
│   │   │       │
│   │   │       └───Tags
│   │   │           │   TagResource.php
│   │   │           │
│   │   │           ├───Pages
│   │   │           │       CreateTag.php
│   │   │           │       EditTag.php
│   │   │           │       ListTags.php
│   │   │           │
│   │   │           ├───Schemas
│   │   │           │       TagForm.php
│   │   │           │
│   │   │           └───Tables
│   │   │                   TagsTable.php
│   │   │
│   │   ├───Evenement
│   │   │   │   EvenementCluster.php
│   │   │   │
│   │   │   └───Resources
│   │   │       ├───Activites
│   │   │       │   │   ActiviteResource.php
│   │   │       │   │
│   │   │       │   ├───Pages
│   │   │       │   │       CreateActivite.php
│   │   │       │   │       EditActivite.php
│   │   │       │   │       ListActivites.php
│   │   │       │   │       ViewActivite.php
│   │   │       │   │
│   │   │       │   ├───Schemas
│   │   │       │   │       ActiviteForm.php
│   │   │       │   │       ActiviteInfolist.php
│   │   │       │   │
│   │   │       │   └───Tables
│   │   │       │           ActivitesTable.php
│   │   │       │
│   │   │       ├───Evenements
│   │   │       │   │   EvenementResource.php
│   │   │       │   │
│   │   │       │   ├───Pages
│   │   │       │   │       CreateEvenement.php
│   │   │       │   │       EditEvenement.php
│   │   │       │   │       ListEvenements.php
│   │   │       │   │       ViewEvenement.php
│   │   │       │   │
│   │   │       │   ├───RelationManagers
│   │   │       │   │       ActiviteRelationManager.php
│   │   │       │   │       ParticipantRelationManager.php
│   │   │       │   │
│   │   │       │   ├───Schemas
│   │   │       │   │       EvenementForm.php
│   │   │       │   │       EvenementInfolist.php
│   │   │       │   │
│   │   │       │   └───Tables
│   │   │       │           EvenementsTable.php
│   │   │       │
│   │   │       └───Participants
│   │   │           │   ParticipantResource.php
│   │   │           │
│   │   │           ├───Pages
│   │   │           │       CreateParticipant.php
│   │   │           │       EditParticipant.php
│   │   │           │       ListParticipants.php
│   │   │           │       ViewParticipant.php
│   │   │           │
│   │   │           ├───Schemas
│   │   │           │       ParticipantForm.php
│   │   │           │       ParticipantInfolist.php
│   │   │           │
│   │   │           └───Tables
│   │   │                   ParticipantsTable.php
│   │   │
│   │   ├───Profile
│   │   │   │   ProfileCluster.php
│   │   │   │
│   │   │   └───Pages
│   │   │           AutresInfos.php
│   │   │           Compte.php
│   │   │           MotDePasse.php
│   │   │
│   │   └───Sae
│   │       │   SaeCluster.php
│   │       │
│   │       └───Pages
│   │               SaeInformations.php
│   │
│   ├───Coachs
│   │   ├───Auth
│   │   │       CoachRegister.php
│   │   │
│   │   ├───Clusters
│   │   │   └───Profile
│   │   │       │   ProfileCluster.php
│   │   │       │
│   │   │       └───Pages
│   │   │               AutresInfos.php
│   │   │               Compte.php
│   │   │               MotDePasse.php
│   │   │
│   │   ├───Pages
│   │   │       CoachDashboard.php
│   │   │       DataGroup.php
│   │   │       Entrepreneurs.php
│   │   │
│   │   ├───Resources
│   │   │   └───Projets
│   │   │       │   ProjetResource.php
│   │   │       │
│   │   │       ├───Pages
│   │   │       │       CreateProjet.php
│   │   │       │       DataGroupDetailProjet.php
│   │   │       │       EditProjet.php
│   │   │       │       ListProjets.php
│   │   │       │       ViewProjet.php
│   │   │       │
│   │   │       ├───Schemas
│   │   │       │       ProjetForm.php
│   │   │       │       ProjetInfolist.php
│   │   │       │
│   │   │       └───Tables
│   │   │               ProjetsTable.php
│   │   │
│   │   └───Widgets
│   │           CoachEntrepreneursTableWidget.php
│   │           CoachGreetingWidget.php
│   │           CoachProjectsBySectorChart.php
│   │           CoachStatsWidget.php
│   │
│   ├───Entrepreneur
│   │   ├───Auth
│   │   │       EntrepreneurRegister.php
│   │   │
│   │   ├───Clusters
│   │   │   └───Profile
│   │   │       │   ProfileCluster.php
│   │   │       │
│   │   │       └───Pages
│   │   │               AutresInfos.php
│   │   │               Compte.php
│   │   │               MotDePasse.php
│   │   │
│   │   ├───Pages
│   │   │       DataGroup.php
│   │   │       EntrepreneurDashboard.php
│   │   │       Projet.php
│   │   │
│   │   ├───Resources
│   │   │   ├───BusinessPlans
│   │   │   │   │   BusinessPlanResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateBusinessPlan.php
│   │   │   │   │       EditBusinessPlan.php
│   │   │   │   │       ListBusinessPlans.php
│   │   │   │   │       ViewBusinessPlan.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       BusinessPlanForm.php
│   │   │   │   │       BusinessPlanInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           BusinessPlansTable.php
│   │   │   │
│   │   │   ├───Cours
│   │   │   │   │   CourResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateCour.php
│   │   │   │   │       EditCour.php
│   │   │   │   │       ListCours.php
│   │   │   │   │       ViewCour.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       CourForm.php
│   │   │   │   │       CourInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           CoursTable.php
│   │   │   │
│   │   │   ├───DemandeAccompagnements
│   │   │   │   │   DemandeAccompagnementResource.php
│   │   │   │   │
│   │   │   │   ├───Pages
│   │   │   │   │       CreateDemandeAccompagnement.php
│   │   │   │   │       EditDemandeAccompagnement.php
│   │   │   │   │       ListDemandeAccompagnements.php
│   │   │   │   │       ViewDemandeAccompagnement.php
│   │   │   │   │
│   │   │   │   ├───Schemas
│   │   │   │   │       DemandeAccompagnementForm.php
│   │   │   │   │       DemandeAccompagnementInfolist.php
│   │   │   │   │
│   │   │   │   └───Tables
│   │   │   │           DemandeAccompagnementsTable.php
│   │   │   │
│   │   │   └───LivrableProjets
│   │   │       │   LivrableProjetResource.php
│   │   │       │
│   │   │       ├───Pages
│   │   │       │       CreateLivrableProjet.php
│   │   │       │       EditLivrableProjet.php
│   │   │       │       ListLivrableProjets.php
│   │   │       │       ViewLivrableProjet.php
│   │   │       │
│   │   │       ├───Schemas
│   │   │       │       LivrableProjetForm.php
│   │   │       │       LivrableProjetInfolist.php
│   │   │       │
│   │   │       └───Tables
│   │   │               LivrableProjetsTable.php
│   │   │
│   │   └───Widgets
│   │           EntrepreneurCoachInfoWidget.php
│   │           EntrepreneurGreetingWidget.php
│   │           EntrepreneurSaeInfoWidget.php
│   │           EntrepreneurStatsWidget.php
│   │
│   ├───Forms
│   │   └───Components
│   │           ImageRadioGroup.php
│   │
│   ├───Infolists
│   │   └───Components
│   │           AudioPlayerEntry.php
│   │           PdfDisplayEntry.php
│   │           VideoPlayerEntry.php
│   │
│   ├───Pages
│   │   │   Coachs.php
│   │   │   DashBoardSae.php
│   │   │   Entrepreneurs.php
│   │   │   FormulairePage.php
│   │   │   LivrablesEntrepreneur.php
│   │   │
│   │   └───Auth
│   │       └───Saes
│   │               SaesRegisterPage.php
│   │
│   ├───Resources
│   │   ├───AccompagnementActifs
│   │   │   │   AccompagnementActifResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateAccompagnementActif.php
│   │   │   │       EditAccompagnementActif.php
│   │   │   │       ListAccompagnementActifs.php
│   │   │   │       ViewAccompagnementActif.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       AccompagnementActifForm.php
│   │   │   │       AccompagnementActifInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           AccompagnementActifsTable.php
│   │   │
│   │   ├───CoursResource
│   │   │   │   CoursResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateCours.php
│   │   │   │       EditCours.php
│   │   │   │       ListCours.php
│   │   │   │       ViewCour.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       CourForm.php
│   │   │   │       CourInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           CoursTable.php
│   │   │
│   │   ├───DemandeAccompagnements
│   │   │   │   DemandeAccompagnementResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateDemandeAccompagnement.php
│   │   │   │       EditDemandeAccompagnement.php
│   │   │   │       ListDemandeAccompagnements.php
│   │   │   │       ViewDemandeAccompagnement.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       DemandeAccompagnementForm.php
│   │   │   │       DemandeAccompagnementInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           DemandeAccompagnementsTable.php
│   │   │
│   │   ├───DocumentSaes
│   │   │   │   DocumentsSaeResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateDocumentsSae.php
│   │   │   │       EditDocumentsSae.php
│   │   │   │       ListDocumentsSaes.php
│   │   │   │       ViewDocumentsSae.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       DocumentsSaeForm.php
│   │   │   │       DocumentsSaeInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           DocumentsSaesTable.php
│   │   │
│   │   ├───Entrepreneurs
│   │   │   │   EntrepreneurResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateEntrepreneur.php
│   │   │   │       EditEntrepreneur.php
│   │   │   │       ListEntrepreneurs.php
│   │   │   │       ViewEntrepreneur.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       EntrepreneurForm.php
│   │   │   │       EntrepreneurInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           EntrepreneursTable.php
│   │   │
│   │   ├───FormResponses
│   │   │   │   FormResponseResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateFormResponse.php
│   │   │   │       EditFormResponse.php
│   │   │   │       ListFormResponses.php
│   │   │   │       ViewFormResponse.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       FormResponseForm.php
│   │   │   │       FormResponseInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           FormResponsesTable.php
│   │   │
│   │   ├───Forms
│   │   │   │   FormResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateForm.php
│   │   │   │       EditForm.php
│   │   │   │       FormulaireTest.php
│   │   │   │       ListForms.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       FormForm.php
│   │   │   │
│   │   │   └───Tables
│   │   │           FormsTable.php
│   │   │
│   │   ├───ProgrammeAccompagnements
│   │   │   │   ProgrammeAccompagnementResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateProgrammeAccompagnement.php
│   │   │   │       EditProgrammeAccompagnement.php
│   │   │   │       ListProgrammeAccompagnements.php
│   │   │   │
│   │   │   └───RelationManagers
│   │   │           FormulairesRelationManager.php
│   │   │           ProjetsRelationManager.php
│   │   │
│   │   ├───Projets
│   │   │   │   ProjetResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateResponseProjet.php
│   │   │   │       DataGroupDetailProjet.php
│   │   │   │       EditProjet.php
│   │   │   │       ListProjets.php
│   │   │   │       ViewProjet.php
│   │   │   │
│   │   │   ├───RelationManagers
│   │   │   │       ProgrammeAccompagnementsRelationManager.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       ProjetForm.php
│   │   │   │       ProjetInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           ProjetsTable.php
│   │   │
│   │   ├───ReponseFormulaires
│   │   │   │   ReponseFormulaireResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateReponseFormulaire.php
│   │   │   │       EditReponseFormulaire.php
│   │   │   │       ListReponseFormulaires.php
│   │   │   │       ViewReponseFormulaire.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       ReponseFormulaireForm.php
│   │   │   │       ReponseFormulaireInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           ReponseFormulairesTable.php
│   │   │
│   │   ├───RessourceCourResource
│   │   │   │   RessourceCourResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateRessourceCour.php
│   │   │   │       EditRessourceCour.php
│   │   │   │       ListRessourceCours.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       RessourceCourForm.php
│   │   │   │       RessourceCourInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           RessourceCoursTable.php
│   │   │
│   │   ├───TypeDocumentSaes
│   │   │   │   TypeDocumentSaeResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateTypeDocumentSae.php
│   │   │   │       EditTypeDocumentSae.php
│   │   │   │       ListTypeDocumentSaes.php
│   │   │   │       ViewTypeDocumentSae.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       TypeDocumentSaeForm.php
│   │   │   │       TypeDocumentSaeInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           TypeDocumentSaesTable.php
│   │   │
│   │   ├───TypeLivrableEntrepreneurs
│   │   │   │   TypeLivrableEntrepreneurResource.php
│   │   │   │
│   │   │   ├───Pages
│   │   │   │       CreateTypeLivrableEntrepreneur.php
│   │   │   │       EditTypeLivrableEntrepreneur.php
│   │   │   │       ListTypeLivrableEntrepreneurs.php
│   │   │   │       ViewTypeLivrableEntrepreneur.php
│   │   │   │
│   │   │   ├───Schemas
│   │   │   │       TypeLivrableEntrepreneurForm.php
│   │   │   │       TypeLivrableEntrepreneurInfolist.php
│   │   │   │
│   │   │   └───Tables
│   │   │           TypeLivrableEntrepreneursTable.php
│   │   │
│   │   └───Users
│   │       │   UserResource.php
│   │       │
│   │       ├───Pages
│   │       │       CreateUser.php
│   │       │       EditUser.php
│   │       │       ListUsers.php
│   │       │       ViewUser.php
│   │       │
│   │       ├───Schemas
│   │       │       UserForm.php
│   │       │       UserInfolist.php
│   │       │
│   │       └───Tables
│   │               UsersTable.php
│   │
│   ├───Traits
│   │   │   AutresInfosFormTrait.php
│   │   │   CompteFormTrait.php
│   │   │   MotDePasseFormTrait.php
│   │   │
│   │   └───AuthTrait
│   │           AccessEntrepreneurResourceTrait.php
│   │           AccessResourceTrait.php
│   │
│   └───Widgets
│           AccompagnementQuickActionsWidget.php
│           EntrepreneursEvolutionChart.php
│           ProjetsSecteurChart.php
│           RecentEntrepreneursTable.php
│           SAEStatsOverview.php
│
├───Helper
│   │   CompoenentHelper.php
│   │   GlobalFunctions.php
│   │   NotificationHelper.php
│   │
│   └───Resources
│       ├───Schemas
│       │       CoachHelper.php
│       │
│       └───User
│               UserComponents.php
│
├───Http
│   ├───Controllers
│   │   │   Controller.php
│   │   │   CoursController.php
│   │   │   RessourceCourController.php
│   │   │
│   │   ├───Api
│   │   │       ArticleController.php
│   │   │       EventController.php
│   │   │       OutilsController.php
│   │   │       PerformanceController.php
│   │   │
│   │   ├───Auth
│   │   │       AuthenticatedSessionController.php
│   │   │       ConfirmablePasswordController.php
│   │   │       EmailVerificationNotificationController.php
│   │   │       EmailVerificationPromptController.php
│   │   │       NewPasswordController.php
│   │   │       PasswordResetLinkController.php
│   │   │       RegisteredUserController.php
│   │   │       VerifyEmailController.php
│   │   │
│   │   └───Settings
│   │           PasswordController.php
│   │           ProfileController.php
│   │
│   ├───Middleware
│   │       AdminMiddleware.php
│   │       HandleAppearance.php
│   │       HandleInertiaRequests.php
│   │       RedirectToPanelMiddleware.php
│   │
│   ├───Requests
│   │   ├───Auth
│   │   │       LoginRequest.php
│   │   │
│   │   └───Settings
│   │           ProfileUpdateRequest.php
│   │
│   └───Resources
│           CoursResource.php
│           RessourceCourResource.php
│
├───Livewire
│   │   FormRenderer.php
│   │   RegistrationForm.php
│   │   TypeSaeComponent.php
│   │
│   ├───Auth
│   │   └───Register
│   │           AdminRegister.php
│   │           CoachRegister.php
│   │           EntrepreneurRegister.php
│   │           PartenaireRegister.php
│   │           SaeRegister.php
│   │
│   ├───Filament
│   │   └───Entrepreneur
│   │           ProjectView.php
│   │
│   └───Projet
│           DataGroup.php
│
├───Models
│       AccompagnementActif.php
│       Activite.php
│       Admin.php
│       BusinessPlan.php
│       Cour.php
│       DemandeAccompagnement.php
│       DocumentsSae.php
│       Entrepreneur.php
│       Evenement.php
│       Form.php
│       FormResponse.php
│       LivrableProjet.php
│       Notation.php
│       Participant.php
│       Post.php
│       PostCategory.php
│       ProgrammeAccompagnement.php
│       Projet.php
│       RessourceCour.php
│       Sae.php
│       Tag.php
│       TypeDocumentSae.php
│       TypeLivrableEntrepreneur.php
│       TypePersona.php
│       TypeSae.php
│       TypeUser.php
│       Universite.php
│       User.php
│
├───Policies
│       CoursPolicy.php
│       RessourceCourPolicy.php
│
├───Providers
│   │   AppServiceProvider.php
│   │
│   └───Filament
│           AdminPanelProvider.php
│           CoachsPanelProvider.php
│           EntrepreneurPanelProvider.php
│           SaesPanelProvider.php
│
├───Rules
│       EntrepreneurPeutFaireDemandeRule.php
│
└───Services
        AuthServices.php
```

---

## Vue d'ensemble

Le projet est organisé autour de plusieurs "Panels" Filament. Chaque panel représente une interface d'administration distincte, avec ses propres ressources (gestion de données), pages, et widgets.

La configuration de chaque panel est définie dans un `PanelProvider` spécifique, situé dans le dossier `app/Providers/Filament/`. Les composants de l'interface utilisateur (Ressources, Pages, Widgets) pour chaque panel sont organisés par convention dans des sous-dossiers correspondants sous `app/Filament/`.

Le projet contient les 4 panels suivants :
- **Admin**
- **Coachs**
- **Entrepreneur**
- **Saes**

---

## 1. Panel Administrateur (`Admin`)

C'est le panel principal qui offre un contrôle complet sur toutes les données de l'application.

- **Fichier de Configuration :** `app/Providers/Filament/AdminPanelProvider.php`
- **Dossier des Composants :** `app/Filament/Admin/`

### Ressources du Panel Admin

Ce panel gère 16 ressources, offrant des interfaces CRUD complètes pour les modèles correspondants.

1.  `AccompagnementActifResource.php`
2.  `AdminResource.php`
3.  `CourResource.php`
4.  `DemandeAccompagnementResource.php`
5.  `DocumentsSaeResource.php`
6.  `EntrepreneurResource.php`
7.  `LivrableProjetResource.php`
8.  `NotationResource.php`
9.  `ProgrammeAccompagnementResource.php`
10. `ProjetResource.php`
11. `RessourceCoursResource.php`
12. `SaeResource.php`
13. `TypeDocumentSaeResource.php`
14. `TypeLivrableEntrepreneurResource.php`
15. `TypeSaeResource.php`
16. `UserResource.php`

---

## 2. Panel des Coachs (`Coachs`)

Ce panel est destiné aux utilisateurs ayant le rôle de coach, leur donnant accès à la gestion des projets.

- **Fichier de Configuration :** `app/Providers/Filament/CoachsPanelProvider.php`
- **Dossier des Composants :** `app/Filament/Coachs/`

### Ressources du Panel Coachs

1.  `ProjetResource.php`

---

## 3. Panel Entrepreneur

Ce panel est l'interface pour les entrepreneurs, leur permettant de gérer leurs propres informations et projets.

- **Fichier de Configuration :** `app/Providers/Filament/EntrepreneurPanelProvider.php`
- **Dossier des Composants :** `app/Filament/Entrepreneur/`

### Ressources du Panel Entrepreneur

1.  `BusinessPlanResource.php`
2.  `CourResource.php`
3.  `DemandeAccompagnementResource.php`
4.  `LivrableProjetResource.php`

---

## 4. Panel SAE (`Saes`)

Ce panel est dédié à la gestion des SAE (Situations d'Apprentissage et d'Évaluation).

- **Fichier de Configuration :** `app/Providers/Filament/SaesPanelProvider.php`
- **Dossier des Composants :** `app/Filament/Saes/` (La structure interne de ce dossier n'a pas été détaillée lors de l'analyse initiale).
