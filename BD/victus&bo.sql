-- Creation de la base de données de notre TV Shows

show databases;
create database victus_and_bo;
use victus_and_bo;
-- ------------------------------------------
-- Creation des différentes TABLES de la BD
show tables;
DROP TABLE IF EXISTS serie;
create table serie (
  id_serie VARCHAR(20) NOT NULL,
  titre_serie VARCHAR(50) NOT NULL,
  affiche_serie VARCHAR(250),
  nb_saison int not null
);

DROP TABLE IF EXISTS saison;
create table saison(
   id_saison VARCHAR(20) NOT NULL,
   titre_saison VARCHAR(50),
   num_saison int NOT NULL,
   affiche_saison VARCHAR(250),
   id_serie VARCHAR(20) NOT NULL
);

DROP TABLE IF EXISTS episode;
create table episode(
   id_epi VARCHAR(20) NOT NULL,
   titre_epi VARCHAR(50),
   synopsis TEXT,
   duree int NOT NULL,
   id_saison VARCHAR(50) NOT NULL
);

DROP TABLE IF EXISTS realisateur;
create table realisateur(
  id_real VARCHAR(20) NOT NULL,
  nom_real VARCHAR(20) NOT NULL, 
  photo_real VARCHAR(250)
);

DROP TABLE IF EXISTS acteur;
create table acteur(
  id_act VARCHAR(20) NOT NULL,
  nom_act VARCHAR(20) NOT NULL, 
  photo_act VARCHAR(250)
);

DROP TABLE IF EXISTS tag;
create table tag(
   id_tag VARCHAR(20) NOT NULL,
   nom_tag VARCHAR(20) NOT NULL
);

DROP TABLE IF EXISTS serie_tag;
create table serie_tag(
    id_serie VARCHAR(20) NOT NULL,
    id_tag VARCHAR(20) NOT NULL
);

DROP TABLE IF EXISTS saison_act;
create table saison_act(
    id_saison VARCHAR(20) NOT NULL,
    id_act VARCHAR(20) NOT NULL
);

DROP TABLE IF EXISTS epi_real;
create table epi_real(
    id_epi VARCHAR(20) NOT NULL,
    id_real VARCHAR(20) NOT NULL
);




show tables;

-- Attribution des clés primaires/étrangères pour les différentes TABLES

ALTER TABLE serie 
ADD CONSTRAINT pk_serie primary key (id_serie);

ALTER TABLE saison 
ADD CONSTRAINT pk_saison primary key (id_saison),
ADD CONSTRAINT fk_serie foreign key (id_serie) references serie(id_serie);

ALTER TABLE episode 
ADD CONSTRAINT pk_episode primary key (id_epi),
ADD CONSTRAINT fk_saison foreign key (id_saison) references saison(id_saison);

ALTER TABLE realisateur 
ADD CONSTRAINT pk_realisateur primary key (id_real);

ALTER TABLE acteur 
ADD CONSTRAINT pk_acteur primary key (id_act);

ALTER TABLE tag 
ADD CONSTRAINT pk_tag primary key (id_tag);

ALTER TABLE serie_tag 
ADD CONSTRAINT pk_serie_tag PRIMARY KEY (id_serie, id_tag),
ADD CONSTRAINT fk_serie_serie_tag FOREIGN KEY (id_serie) references serie(id_serie),
ADD CONSTRAINT fk_tag_serie_tag FOREIGN KEY (id_tag) references tag(id_tag);

ALTER TABLE saison_act
ADD CONSTRAINT pk_saison_act PRIMARY KEY (id_saison, id_act),
ADD CONSTRAINT fk_saison_saison_act FOREIGN KEY (id_saison) references saison(id_saison),
ADD CONSTRAINT fk_act_saison_act FOREIGN KEY (id_act) references acteur(id_act);

ALTER TABLE epi_real
ADD CONSTRAINT pk_epi_real PRIMARY KEY (id_epi, id_real),
ADD CONSTRAINT fk_epi_epi_real FOREIGN KEY (id_epi) references episode(id_epi),
ADD CONSTRAINT fk_real_epi_real FOREIGN KEY ( id_real) references realisateur(id_real);

-- Remplir la Table serie
insert into serie(id_serie, titre_serie, affiche_serie, nb_saison) values  
("Serie01", "Agence Tous Risque", "../Front/img/ATR.jpeg", 4),
("Serie02", "Weak Hero", "../Front/img/WH.jpeg", 2), 
("Serie03", "Kaiju no 8", "../Front/img/KN8.jpeg", 1), 
("Serie04", "The Boys", "../Front/img/TB;jpeg", 3), 
("Serie05", "Little Britain", "../Front/img/LB.jpeg", 3), 
("Serie06", "The Last Of Us", "../Front/img/TLOU.jpeg", 2), 
("Serie07", "the Last Dance", "../Front/img/TLD.jpeg", 1), 
("Serie08", "Sherlock", "../Front/img/SH.jpeg", 4);

-- Remplir la Table saison
insert into saison(id_saison, titre_saison, num_saison, affiche_saison, id_serie) values 
("Serie01_S1", "Saison 1 de l'agence tous risque", 1, "../Front/img/ATR_S1.jpeg", "Serie01"), 
("Serie01_S2", "Saison 2 de l'agence tous risque", 2, "../Front/img/ATR_S2.jpeg", "Serie01"), 
("Serie01_S3", "Saison 3 de l'agence tous risque", 3, "../Front/img/ATR_S3.jpeg", "Serie01"), 
("Serie01_S4", "Saison 4 de l'agence tous risque", 4, "../Front/img/ATR_S4.jpeg", "Serie01"), 
("Serie02_S1", "Weak Hero Class 1", 1, "../Front/img/WH_S1.jpeg", "Serie02"), 
("Serie02_S2", "Weak Hero Class 2", 2, "../Front/img/WH_S2.jpeg", "Serie02"), 
("Serie03_S1", "The Kaiju no 8", 1, "../Front/img/KN8_S1.jpeg", "Serie03"), 
("Serie04_S1", "The Boys vs Seven", 1, "../Front/img/TB_S1.jpeg", "Serie04"), 
("Serie04_S2", "The Boys vs Vought", 2, "../Front/img/TB_S2.jpeg", "Serie04"), 
("Serie04_S3", "Little Soldier", 3, "../Front/img/TB_S3.jpeg", "Serie04"), 
("Serie05_S1", "Le Comic Relief Special", 1, "../Front/img/LB_S1.jpeg", "Serie05"), 
("Serie05_S2", "A l'etranger", 2, "../Front/img/LB_S2.jpeg", "Serie05"), 
("Serie05_S3", "La petite Bretagne vit-elle ?", 3, "../Front/img/LB_S3.jpeg", "Serie05"), 
("Serie06_S1", "Saison 1", 1, "../Front/img/TLOS_S1.jpeg", "Serie06"), 
("Serie06_S2", "Saison 2", 2, "../Front/img/TLOS_S2.jpeg", "Serie06"), 
("Serie07_S1", "The Chicago Bulls Dynasty", 1, "../Front/img/TLD_S1.jpeg", "Serie07"), 
("Serie08_S1", "Saison 1", 1, "../Front/img/SH_S1.jpeg", "Serie08"), 
("Serie08_S2", "Saison 2", 2, "../Front/img/SH_S2.jpeg", "Serie08"), 
("Serie08_S3", "Saison 3", 3, "../Front/img/SH_S3.jpeg", "Serie08"), 
("Serie08_S4", "Saison 4", 4, "../Front/img/SH_S4.jpeg", "Serie08");


-- remplir la table episode avec les différents episodes de toutes les saisons de chaque Série

-- Agence Tous Risque Saison 1, 2 et 3 
INSERT INTO episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES
("Serie01_S1_EP01", "Panic on the Beach", "L'équipe se rend à Las Vegas pour aider une journaliste face à un gang local.", 45, "Serie01_S1"),
("Serie01_S1_EP02", "The Only Church in Town", "Hannibal se fait passer pour un colonel à la retraite afin d'infiltrer une entreprise louche.", 45, "Serie01_S1"),
("Serie01_S1_EP03", "Children of the Corn", "Une mission de routine tourne mal quand l'équipe tombe dans une embuscade.", 45, "Serie01_S1"),
("Serie01_S1_EP04", "A Nice Place to Visit", "Murdock se déguise en pilote d'avion pour aider l'équipe à échapper à une capture.", 45, "Serie01_S1"),
("Serie01_S1_EP05", "Black Day at Bad Rock", "B.A. affronte son passé en revenant dans sa ville natale pour sauver un ami d'enfance.", 45, "Serie01_S1"),
("Serie01_S1_EP06", "The Beast from the East", "Une mission de sauvetage tourne mal, l'équipe doit se débarrasser d'un cartel de drogue.", 45, "Serie01_S1"),
("Serie01_S1_EP07", "The Debt", "L'équipe infiltre une entreprise de haute technologie pour récupérer des informations sensibles.", 45, "Serie01_S1"),
("Serie01_S1_EP08", "The Big Squeeze", "Un ancien allié demande de l'aide pour retrouver une femme disparue, mais les choses prennent une tournure dangereuse.", 45, "Serie01_S1"),
("Serie01_S1_EP09", "The Sound of Thunder", "Hannibal et B.A. sont capturés par des pirates de l'air, mais ils réussissent à s'échapper avec ruse.", 45, "Serie01_S1"),
("Serie01_S1_EP10", "Bounty", "Murdock et Face doivent sauver un groupe de journalistes pris en otage dans une zone de guerre.", 45, "Serie01_S1"),
("Serie01_S1_EP11", "Holiday in the Hills", "L'équipe doit sauver un scientifique pris au piège dans un laboratoire secret.", 45, "Serie01_S1"),
("Serie01_S1_EP12", "The A-Team", "Face à une menace nucléaire, l'équipe doit empêcher un groupe d'espions de vendre des informations classifiées.", 45, "Serie01_S1"),

-- Agence Tous Risque Saison 2
("Serie01_S2_EP01", "The Night the Lights Went Out in Georgia", "L'équipe se rend en Colombie pour stopper un trafic de drogue à grande échelle.", 45, "Serie01_S2"),
("Serie01_S2_EP02", "The Only Church in Town", "Un ancien membre de l'équipe refait surface avec des informations cruciales, mais est poursuivi par des tueurs.", 45, "Serie01_S2"),
("Serie01_S2_EP03", "The Last Will", "B.A. est capturé par une organisation terroriste, et l'équipe doit le libérer avant qu'il ne soit exécuté.", 45, "Serie01_S2"),
("Serie01_S2_EP04", "Money, Money, Money", "L'équipe infiltre une base militaire pour sauver des otages pris en charge par une armée rebelle.", 45, "Serie01_S2"),
("Serie01_S2_EP05", "When the Wheels Aren't Turning", "Hannibal et Face sauvent un groupe d'enfants capturés par un cartel de la drogue en Asie du Sud-Est.", 45, "Serie01_S2"),
("Serie01_S2_EP06", "Aerial Assault", "L'équipe déjoue un complot visant à assassiner un diplomate lors d'une conférence internationale.", 45, "Serie01_S2"),
("Serie01_S2_EP07", "A-Team is Back", "Une mission de sauvetage dans une ville envahie par des insurgés se transforme en piège mortel pour l'équipe.", 45, "Serie01_S2"),
("Serie01_S2_EP08", "The Big Squeeze", "Face et Murdock doivent infiltrer une prison pour sauver un espion important.", 45, "Serie01_S2"),
("Serie01_S2_EP09", "The Sun Never Sets", "L'équipe sauve un scientifique en danger dans un laboratoire secret, mais un traître les attend à l'extérieur.", 45, "Serie01_S2"),
("Serie01_S2_EP10", "Bodyguard", "B.A. doit affronter son plus grand ennemi dans un combat épique pour la liberté.", 45, "Serie01_S2"),
("Serie01_S2_EP11", "The Devil to Pay", "Murdock se retrouve piégé dans une mission d'infiltration dans une zone de guerre en Afrique.", 45, "Serie01_S2"),
("Serie01_S2_EP12", "The Soldier's Return", "Un réseau d'espionnage mondial met l'équipe face à un ancien ennemi, forçant des alliances inattendues.", 45, "Serie01_S2"),

-- Agence Tous Risque Saison 3
("Serie01_S3_EP01", "The Memory of the Lost", "L'équipe doit stopper un complot visant à voler une arme nucléaire.", 45, "Serie01_S3"),
("Serie01_S3_EP02", "The Good Old Days", "B.A. et Murdock sont capturés par des mercenaires en Russie et doivent s'évader.", 45, "Serie01_S3"),
("Serie01_S3_EP03", "Behind the Walls", "Face se fait passer pour un marchand d'armes pour récupérer des informations classifiées.", 45, "Serie01_S3"),
("Serie01_S3_EP04", "Fugitive", "L'équipe enquête sur une série de meurtres liés à un cartel en Europe de l'Est.", 45, "Serie01_S3"),
("Serie01_S3_EP05", "The Great Escape", "Murdock doit piloter un avion volé à travers une tempête pour sauver un groupe de journalistes.", 45, "Serie01_S3"),
("Serie01_S3_EP06", "The Big Heist", "L'équipe se rend à Paris pour arrêter une organisation criminelle qui s'attaque à des diplomates.", 45, "Serie01_S3"),
("Serie01_S3_EP07", "Betrayed", "Une mission sous couverture dans un casino de Monte Carlo met l'équipe face à une organisation internationale.", 45, "Serie01_S3"),
("Serie01_S3_EP08", "The Longest Day", "Face et Hannibal sauvent une famille prise en otage par un gang armé dans une petite ville mexicaine.", 45, "Serie01_S3"),
("Serie01_S3_EP09", "Murder Mystery", "L'équipe doit infiltrer une base militaire en plein cœur du désert pour sauver des prisonniers de guerre.", 45, "Serie01_S3"),
("Serie01_S3_EP10", "Deadline", "Une mission de sauvetage dans une ville dominée par des forces paramilitaires exige un plan audacieux.", 45, "Serie01_S3"),
("Serie01_S3_EP11", "The Secret Operation", "L'équipe infiltre un centre de recherche sur des armes biologiques pour empêcher un attentat.", 45, "Serie01_S3"),
("Serie01_S3_EP12", "Deadly Pursuit", "Hannibal et Murdock sont envoyés dans une mission de sabotage pour détruire une installation secrète.", 45, "Serie01_S3");


-- Weak Hero Saison 1 et 2

-- Weak Hero Saison 1
insert into episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES
("Serie02_S1_EP01", "Episode 1: The Weak Hero", "Un jeune étudiant faible doit affronter les défis d'une école où la violence règne.", 42, "Serie02_S1"),
("Serie02_S1_EP02", "Episode 2: School Rivalries", "Les tensions augmentent entre les étudiants qui se battent pour le pouvoir et le contrôle.", 41, "Serie02_S1"),
("Serie02_S1_EP03", "Episode 3: New Alliances", "Le protagoniste forme une alliance improbable avec d'autres étudiants pour survivre à l'école.", 46, "Serie02_S1"),
("Serie02_S1_EP04", "Episode 4: Breaking Point", "L'étudiant faible se retrouve à un point de rupture et doit décider s'il va se battre ou fuir.", 43, "Serie02_S1"),
("Serie02_S1_EP05", "Episode 5: First Strike", "Un affrontement avec un groupe de rivaux entraîne des conséquences imprévues pour notre héros.", 42, "Serie02_S1"),
("Serie02_S1_EP06", "Episode 6: Lost Trust", "Un membre de l'alliance trahit les autres, mettant tout le monde en danger.", 41, "Serie02_S1"),
("Serie02_S1_EP07", "Episode 7: The Weakness Exposed", "Les faiblesses du héros sont exposées et il doit faire face à des ennemis plus puissants.", 46, "Serie02_S1"),
("Serie02_S1_EP08", "Episode 8: Fight Back", "Après avoir été poussé à ses limites, le héros décide de se défendre contre ses oppresseurs.", 43, "Serie02_S1"),

-- Weak Hero Saison 2
("Serie02_S2_EP01", "Episode 1: Return to School", "Le héros revient à l'école après un été tumultueux, prêt à affronter de nouveaux défis.", 42, "Serie02_S2"),
("Serie02_S2_EP02", "Episode 2: Allies and Enemies", "De nouvelles alliances se forment tandis que d'anciens ennemis refont surface.", 41, "Serie02_S2"),
("Serie02_S2_EP03", "Episode 3: The Rising Threat", "Un groupe d'étudiants plus forts et plus impitoyables arrive, mettant notre héros à l'épreuve.", 46, "Serie02_S2"),
("Serie02_S2_EP04", "Episode 4: Rebellion", "Le protagoniste mène une rébellion contre ceux qui abusent de leur pouvoir à l'école.", 43, "Serie02_S2"),
("Serie02_S2_EP05", "Episode 5: The Dark Side", "Le héros est confronté à une décision difficile qui pourrait changer sa personnalité à jamais.", 42, "Serie02_S2"),
("Serie02_S2_EP06", "Episode 6: Allies Turned Foes", "Les alliances se brisent et les amis deviennent des ennemis dans une lutte pour le pouvoir.", 41, "Serie02_S2"),
("Serie02_S2_EP07", "Episode 7: Turning Point", "Un moment crucial où tout pourrait changer pour le héros, mais il doit faire face à une grande difficulté.", 46, "Serie02_S2"),
("Serie02_S2_EP08", "Episode 8: Reign of Terror", "L'école plonge dans le chaos alors que les factions s'affrontent pour la domination.", 43, "Serie02_S2");

-- Kaiju No 8, Saison 1
INSERT INTO episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES
("Serie03_S1_EP01", "Episode 1: The Awakening", "Un jeune homme acquiert des pouvoirs surprenants après une rencontre avec un kaiju.", 23, "Serie03_S1"),
("Serie03_S1_EP02", "Episode 2: First Battle", "Le héros doit faire face à son premier combat contre un kaiju dangereux.", 24, "Serie03_S1"),
("Serie03_S1_EP03", "Episode 3: Secrets Revealed", "Des secrets sur les kaijus commencent à émerger, mettant le héros en danger.", 25, "Serie03_S1"),
("Serie03_S1_EP04", "Episode 4: Training Day", "Le protagoniste s'entraîne pour maîtriser ses pouvoirs et se préparer aux combats à venir.", 22, "Serie03_S1"),
("Serie03_S1_EP05", "Episode 5: Battle of the Giants", "Le héros affronte un kaiju plus puissant que jamais.", 23, "Serie03_S1"),
("Serie03_S1_EP06", "Episode 6: Desperate Measures", "Face à une menace écrasante, le héros doit prendre des décisions risquées.", 24, "Serie03_S1"),
("Serie03_S1_EP07", "Episode 7: Kaiju's Revenge", "Les kaijus se vengent, forçant le héros à prendre des mesures désespérées.", 25, "Serie03_S1"),
("Serie03_S1_EP08", "Episode 8: Final Confrontation", "Le héros se prépare pour son ultime affrontement contre les kaijus.", 22, "Serie03_S1"),
("Serie03_S1_EP09", "Episode 9: Unexpected Ally", "Le protagoniste rencontre un allié inattendu pour affronter les kaijus.", 23, "Serie03_S1"),
("Serie03_S1_EP10", "Episode 10: Hidden Truths", "Des vérités cachées sur les kaijus sont révélées.", 24, "Serie03_S1"),
("Serie03_S1_EP11", "Episode 11: Last Stand", "Le héros doit se préparer pour la bataille finale contre les kaijus.", 25, "Serie03_S1"),
("Serie03_S1_EP12", "Episode 12: The Final Battle", "Le dernier affrontement contre les kaijus qui décidera de l'avenir du monde.", 22, "Serie03_S1");

-- The Boys, Saison 1 à 3 

-- The Boys, Saison 1
insert into episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES 
("Serie04_S1_EP01", "Episode 1: The Boys", "Un groupe de vigilants s'attaque aux super-héros corrompus.", 45, "Serie04_S1"),
("Serie04_S1_EP02", "Episode 2: The New Hero", "Un nouvel héros entre en scène, mais ses intentions sont floues.", 48, "Serie04_S1"),
("Serie04_S1_EP03", "Episode 3: Secrets of the Seven", "Les secrets derrière l'organisation des super-héros sont dévoilés.", 50, "Serie04_S1"),
("Serie04_S1_EP04", "Episode 4: Breaking the System", "Les Boys luttent pour exposer la vérité, mais les super-héros contre-attaquent.", 47, "Serie04_S1"),
("Serie04_S1_EP05", "Episode 5: The Hunt", "Une chasse aux super-héros commence, mettant les Boys en danger.", 49, "Serie04_S1"),
("Serie04_S1_EP06", "Episode 6: Betrayal", "Les Boys font face à une trahison qui pourrait tout compromettre.", 51, "Serie04_S1"),
("Serie04_S1_EP07", "Episode 7: Fight for Justice", "Les Boys sont prêts à tout pour faire éclater la vérité.", 52, "Serie04_S1"),
("Serie04_S1_EP08", "Episode 8: The Final Showdown", "Le dernier combat pour mettre fin à l'Empire des super-héros.", 46, "Serie04_S1"),

-- Saison 2 de The Boys
("Serie04_S2_EP01", "Episode 1: The Return", "Les Boys reviennent pour affronter les super-héros et leurs alliés.", 50, "Serie04_S2"),
("Serie04_S2_EP02", "Episode 2: Dark Times", "Les super-héros corrompus se battent pour garder leur pouvoir.", 53, "Serie04_S2"),
("Serie04_S2_EP03", "Episode 3: The Battle Escalates", "La guerre contre les super-héros prend une tournure violente.", 54, "Serie04_S2"),
("Serie04_S2_EP04", "Episode 4: The Hidden Enemy", "Les Boys découvrent une nouvelle menace parmi les super-héros.", 47, "Serie04_S2"),
("Serie04_S2_EP05", "Episode 5: The Inside Job", "Une trahison au sein des Boys met tout en péril.", 49, "Serie04_S2"),
("Serie04_S2_EP06", "Episode 6: Final Countdown", "Les Boys se préparent pour une dernière mission décisive.", 51, "Serie04_S2"),
("Serie04_S2_EP07", "Episode 7: The Last Stand", "Le combat final contre les super-héros commence.", 48, "Serie04_S2"),
("Serie04_S2_EP08", "Episode 8: Victory", "Les Boys remportent leur plus grande victoire, mais à quel prix ?", 50, "Serie04_S2"),

-- Saison 3 de The Boys
("Serie04_S3_EP01", "Episode 1: The New World", "Un nouvel ordre mondial est instauré, avec de nouveaux super-héros.", 52, "Serie04_S3"),
("Serie04_S3_EP02", "Episode 2: The Rising Storm", "Les Boys doivent lutter contre une nouvelle vague de super-héros.", 55, "Serie04_S3"),
("Serie04_S3_EP03", "Episode 3: The War Begins", "Le conflit entre les super-héros et les Boys atteint son apogée.", 57, "Serie04_S3"),
("Serie04_S3_EP04", "Episode 4: Betrayal", "Un ancien allié des Boys les trahit.", 59, "Serie04_S3"),
("Serie04_S3_EP05", "Episode 5: The Final Confrontation", "Le dernier affrontement entre les super-héros et les Boys.", 58, "Serie04_S3"),
("Serie04_S3_EP06", "Episode 6: The Endgame", "La fin de la guerre entre les super-héros et les Boys.", 60, "Serie04_S3"),
("Serie04_S3_EP07", "Episode 7: The Legacy", "Les conséquences de la guerre se font sentir, affectant le monde entier.", 56, "Serie04_S3"),
("Serie04_S3_EP08", "Episode 8: The Last Hurrah", "Le dernier épisode qui conclut l'histoire des Boys.", 55, "Serie04_S3");

-- Little Britain, Saison 1, Saisons 2 et 3 

-- Little Britain Saison 1
insert into episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES ("Serie05_S1_EP01", "Episode 1: The Start", "Les personnages de Little Britain commencent leur voyage à travers des sketchs hilarants.", 40, "Serie05_S1"),
("Serie05_S1_EP02", "Episode 2: The Characters", "Nous découvrons plus de personnages uniques et leurs situations absurdes.", 42, "Serie05_S1"),
("Serie05_S1_EP03", "Episode 3: The Drama", "Les sketches prennent une tournure plus dramatique et surprenante.", 44, "Serie05_S1"),
("Serie05_S1_EP04", "Episode 4: Laughter's End", "Une histoire comique mais poignante sur les personnages de la série.", 41, "Serie05_S1"),
("Serie05_S1_EP05", "Episode 5: The Return", "Certains personnages réapparaissent avec de nouvelles situations encore plus farfelues.", 43, "Serie05_S1"),
("Serie05_S1_EP06", "Episode 6: The Revelation", "Des révélations absurdes à propos des personnages les plus improbables.", 44, "Serie05_S1"),
("Serie05_S1_EP07", "Episode 7: Unexpected Turn", "Les sketchs prennent un tournant inattendu mais toujours comique.", 42, "Serie05_S1"),
("Serie05_S1_EP08", "Episode 8: The Finale", "Le grand final avec une avalanche de gags et de situations irrésistibles.", 45, "Serie05_S1"),

-- Saison 2  de Little Britain
("Serie05_S2_EP01", "Episode 1: The Return", "Les personnages de Little Britain reviennent avec de nouveaux gags.", 40, "Serie05_S2"),
("Serie05_S2_EP02", "Episode 2: The New Faces", "De nouveaux personnages arrivent, ajoutant plus d'absurdité.", 42, "Serie05_S2"),
("Serie05_S2_EP03", "Episode 3: The Twist", "Les situations prennent une tournure encore plus étrange et drôle.", 41, "Serie05_S2"),
("Serie05_S2_EP04", "Episode 4: The Surprise", "Les personnages sont confrontés à des surprises de plus en plus comiques.", 44, "Serie05_S2"),
("Serie05_S2_EP05", "Episode 5: The Chaos", "La comédie atteint son sommet avec des gags imprévisibles.", 43, "Serie05_S2"),
("Serie05_S2_EP06", "Episode 6: The End", "Le dernier épisode de la saison 2, un grand final pour les personnages.", 45, "Serie05_S2"),

-- Saison 3 de Little Britain
("Serie05_S3_EP01", "Episode 1: The Return", "Les personnages de Little Britain reviennent avec des sketchs absurdes.", 40, "Serie05_S3"),
("Serie05_S3_EP02", "Episode 2: The New Faces", "De nouveaux personnages arrivent dans un tourbillon de situations comiques.", 42, "Serie05_S3"),
("Serie05_S3_EP03", "Episode 3: The Chaos", "Les personnages se retrouvent dans des situations chaotiques et imprévisibles.", 41, "Serie05_S3"),
("Serie05_S3_EP04", "Episode 4: The Unexpected", "Les personnages continuent à surprendre avec de nouveaux gags et sketchs absurdes.", 44, "Serie05_S3"),
("Serie05_S3_EP05", "Episode 5: The Finale", "Le dernier épisode de la saison 3 où tout se termine dans une explosion de rires.", 43, "Serie05_S3"),
("Serie05_S3_EP06", "Episode 6: The Last Laugh", "Le grand final avec une série de gags irrésistibles qui concluent la saison.", 45, "Serie05_S3");

-- The Last Of Us, Saison 1 et Saison 2 

-- The Last Of Us, Saison 1
insert into episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES 
("Serie06_S1_EP01", "Episode 1: The Outbreak", "Une pandémie se répand, dévastant la civilisation et transformant les humains en monstres.", 55, "Serie06_S1"),
("Serie06_S1_EP02", "Episode 2: Surviving", "Les survivants cherchent des moyens de subsister dans un monde détruit.", 53, "Serie06_S1"),
("Serie06_S1_EP03", "Episode 3: The Journey", "Deux protagonistes entament un long voyage à travers des territoires dangereux.", 56, "Serie06_S1"),
("Serie06_S1_EP04", "Episode 4: Trust and Betrayal", "Les héros rencontrent d'autres survivants et doivent déterminer qui ils peuvent encore croire.", 57, "Serie06_S1"),
("Serie06_S1_EP05", "Episode 5: The Cost of Survival", "La lutte pour survivre devient de plus en plus difficile, et des sacrifices sont nécessaires.", 54, "Serie06_S1"),
("Serie06_S1_EP06", "Episode 6: Strangers", "De nouveaux visages, mais pas tous sont amicaux.", 51, "Serie06_S1"),
("Serie06_S1_EP07", "Episode 7: The Last Hope", "Les héros découvrent un espoir pour l'avenir, mais à quel prix ?", 58, "Serie06_S1"),
("Serie06_S1_EP08", "Episode 8: The Last Stand", "Le final de la saison où nos héros font face à un ultime défi.", 59, "Serie06_S1"),
("Serie06_S1_EP09", "Episode 9: The End", "La fin de la saison 1 avec une confrontation décisive.", 50, "Serie06_S1"),

-- Saison 2 de The Last Of Us 
("Serie06_S2_EP01", "Episode 1: The Return", "Les héros reviennent avec de nouvelles aventures, mais tout est plus difficile.", 55, "Serie06_S2"),
("Serie06_S2_EP02", "Episode 2: The Hunt", "Les survivants font face à une nouvelle menace.", 53, "Serie06_S2"),
("Serie06_S2_EP03", "Episode 3: Betrayal", "Un membre de l'équipe trahit les autres, mettant tout en danger.", 54, "Serie06_S2"),
("Serie06_S2_EP04", "Episode 4: The Choice", "Des choix difficiles sont faits alors que la lutte pour survivre continue.", 52, "Serie06_S2"),
("Serie06_S2_EP05", "Episode 5: The Journey", "Un voyage dangereux vers un refuge sécurisé.", 58, "Serie06_S2"),
("Serie06_S2_EP06", "Episode 6: Trust", "La confiance entre les héros est mise à l'épreuve.", 50, "Serie06_S2"),
("Serie06_S2_EP07", "Episode 7: The Battle", "Une grande bataille pour la survie et la sécurité.", 59, "Serie06_S2"),
("Serie06_S2_EP08", "Episode 8: The Legacy", "La conclusion de la saison avec des pertes et des victoires importantes.", 60, "Serie06_S2");

-- The Last Dance Saison 1
INSERT INTO episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES
("Serie07_S1_EP01", "Episode 1: The Rise of a Dynasty", "L’histoire de la carrière et de la domination de Michael Jordan avec les Chicago Bulls.", 35, "Serie07_S1"),
("Serie07_S1_EP02", "Episode 2: The Challenges", "Les Bulls affrontent des adversités et des défis tout au long de leur ascension.", 32, "Serie07_S1"),
("Serie07_S1_EP03", "Episode 3: The Game Changers", "Les décisions et les moments clés qui ont changé le cours des choses pour les Bulls.", 33, "Serie07_S1"),
("Serie07_S1_EP04", "Episode 4: The Rivalry", "La rivalité entre Michael Jordan et ses adversaires les plus redoutables.", 37, "Serie07_S1"),
("Serie07_S1_EP05", "Episode 5: The Legacy", "L’impact de la carrière de Michael Jordan sur le basket et la culture.", 40, "Serie07_S1"),
("Serie07_S1_EP06", "Episode 6: The Final Push", "Les Chicago Bulls se battent pour leur dernier titre avec Jordan en tête.", 38, "Serie07_S1"),
("Serie07_S1_EP07", "Episode 7: The Defining Moment", "Les moments décisifs qui ont marqué la fin de l’ère Jordan avec les Bulls.", 36, "Serie07_S1"),
("Serie07_S1_EP08", "Episode 8: The Conclusion", "Le dernier chapitre de l’histoire des Chicago Bulls et de Michael Jordan.", 40, "Serie07_S1"),
("Serie07_S1_EP09", "Episode 9: The End of an Era", "La fin de l’aventure de Michael Jordan avec les Bulls et le début d’une nouvelle phase.", 34, "Serie07_S1"),
("Serie07_S1_EP10", "Episode 10: The Legacy Lives On", "L’héritage de Michael Jordan dans le basket et dans l’histoire des Chicago Bulls.", 39, "Serie07_S1");

-- Sherlock (Saison 1 à 4)
-- Saison 1 de Sherlock
INSERT INTO episode (id_epi, titre_epi, synopsis, duree, id_saison) VALUES
("Serie08_S1_EP01", "Episode 1: A Study in Pink", "Sherlock Holmes et le Dr. Watson résolvent leur premier grand mystère ensemble.", 50, "Serie08_S1"),
("Serie08_S1_EP02", "Episode 2: The Blind Banker", "Sherlock doit résoudre une série de mystères autour de la finance et du crime.", 45, "Serie08_S1"),
("Serie08_S1_EP03", "Episode 3: The Great Game", "Sherlock doit résoudre une série d'énigmes laissées par un mystérieux criminel.", 53, "Serie08_S1"),

-- Saison 2 de Sherlock
("Serie08_S2_EP01", "Episode 1: A Scandal in Belgravia", "Sherlock affronte Irene Adler, une femme aussi intelligente que lui.", 52, "Serie08_S2"),
("Serie08_S2_EP02", "Episode 2: The Hounds of Baskerville", "Sherlock et Watson enquêtent sur une mystérieuse disparition et une créature mythologique.", 50, "Serie08_S2"),
("Serie08_S2_EP03", "Episode 3: The Reichenbach Fall", "Sherlock se bat contre un adversaire redoutable qui met sa vie en danger.", 55, "Serie08_S2"),

-- Saison 3 de Sherlock
("Serie08_S3_EP01", "Episode 1: The Empty Hearse", "Sherlock revient d’entre les morts pour résoudre un autre mystère.", 48, "Serie08_S3"),
("Serie08_S3_EP02", "Episode 2: The Sign of Three", "Sherlock doit résoudre un crime lors du mariage de John Watson.", 50, "Serie08_S3"),
("Serie08_S3_EP03", "Episode 3: His Last Vow", "Sherlock doit affronter un ennemi qui menace tout ce qu’il aime.", 52, "Serie08_S3"),

-- Saison 4 de Sherlock
("Serie08_S4_EP01", "Episode 1: The Six Thatchers", "Sherlock enquête sur un mystère lié à une ancienne amie de John Watson.", 47, "Serie08_S4"),
("Serie08_S4_EP02", "Episode 2: The Lying Detective", "Sherlock se retrouve confronté à un ennemi qui le pousse à ses limites.", 53, "Serie08_S4"),
("Serie08_S4_EP03", "Episode 3: The Final Problem", "Le dernier épisode de Sherlock où des vérités sont révélées et des défis sont surmontés.", 55, "Serie08_S4");

-- Remplir la table realisateur 
insert into realisateur (id_real, nom_real, photo_real) VALUE
("Real01", "Frank Lupo", "../Front/img/FL.jpeg"), 
("Real02", "Stephen Cannell", "../Front/img/SC.jpeg"), 
("Real03", "Kim Jin-Seok", "../Front/img/KJS.jpeg"), 
("Real04", "Yoo Soo-min ", "../Front/img/YSM.jpeg"), 
("Real05", "Naoya Matsumoto", "../Front/img/NM.jpeg"), 
("Real06", "Eric Krikpe", "../Front/img/EK.jpeg"), 
("Real07", "David Walliams", "../Front/img/DW.jpeg"), 
("Real08", "Matt Lucas", "../Front/img/ML.jpeg"), 
("Real09", "Tom Baker", "../Front/img/TB.jpeg"), 
("Real10", "Neil Druckman", "../Front/img/ND.jpeg"), 
("Real11", "Craig Mazin", "../Front/img/CM.jpeg"), 
("Real12", "Anselm Chan", "../Front/img/AC.jpeg"), 
("Real13", "Sue Vertue", "../Front/img/SV.jpeg");

-- Remplir la table des acteurs

INSERT INTO acteur (id_act, nom_act, photo_act) VALUES
-- Agence Tous Risque
("Act01", "George Peppard", "../Front/img/GP.jpeg"),
("Act02", "Dirk Benedict", "../Front/img/DB.jpeg"),
("Act03", "Dwight Schultz", "../Front/img/DS.jpeg"),
("Act04", "Mister T", "../Front/img/MT.jpeg"),

-- Weak Hero
("Act05", "Park Ji-hoon", "../Front/img/PJH.jpeg"),
("Act06", "Choi Hyun-wook", "../Front/img/CHW.jpeg"),
("Act07", "Hong Kyung", "../Front/img/HK.jpeg"),
("Act08", "Ryeoun", "../Front/img/R.jpeg"),
("Act09", "Choi Min-young", "../Front/img/CMY.jpeg"),
("Act10", "Lee Min-jae", "../Front/img/LMJ.jpeg"),
("Act11", "Yoo Su-bin", "../Front/img/YSB.jpeg"),
("Act12", "Bae Na-ra", "../Front/img/BNR.jpeg"),
("Act13", "Lee Jun-young", "../Front/img/LJY.jpeg"),

-- Kaiju No 8
("Act14", "Kafka Hibino", "../Front/img/KH.jpeg"),
("Act15", "Reno Ichikawa", "../Front/img/RI.jpeg"),

-- The Boys
("Act16", "Karl Urban", "../Front/img/KU.jpeg"),
("Act17", "Jack Quaid", "../Front/img/JQ.jpeg"),
("Act18", "Antony Starr", "../Front/img/AS.jpeg"),
("Act19", "Erin Moriarty", "../Front/img/EM.jpeg"),

-- Little Britain
("Act20", "Tom Baker", "../Front/img/TB.jpeg"),
("Act21", "Joann Condon", "../Front/img/JC.jpeg"),
("Act22", "Anthony Head", "../Front/img/AH.jpeg"),
("Act23", "Ruth Jones", "../Front/img/RJ.jpeg"),

-- The Last Of Us 
("Act24", "Pedro Pascal", "../Front/img/PP.jpeg"),
("Act25", "Bella Ramsey", "../Front/img/BR.jpeg"),

-- The Last Dance
("Act26", "Michael Jordan", "../Front/img/MJ.jpeg"),
("Act27", "Scottie Pippen", "../Front/img/SP.jpeg"),
("Act28", "Dennis Rodman", "../Front/img/DR.jpeg"),

-- Sherlock
("Act29", "Benedict Cumberbatch", "../Front/img/BC.jpeg"),
("Act30", "Martin Freeman", "../Front/img/MF.jpeg"),
("Act31", "Rupert Graves", "../Front/img/RG.jpeg"),
("Act32", "Mark Gatiss", "../Front/img/MG.jpeg"),
("Act33", "Andrew Scott", "../Front/img/AScott.jpeg"),
("Act34", "Amanda Abbington", "../Front/img/AA.jpeg");

-- Remplir la table des tag
insert into tag(id_tag, nom_tag) VALUES
("Tag01", "Action"), 
("Tag02", "Drame"),
("Tag03", "Animé"),
("Tag04", "Science-F"),
("Tag05", "Comédie"),
("Tag06", "Horreur"),
("Tag07", "Documentaire"), 
("Tag08", "Thriller");


-- Remplir la table serie_tag
INSERT INTO serie_tag (id_serie, id_tag) VALUES

-- Agence Tous Risque : Action, Thriller
("Serie01", "Tag01"),
("Serie01", "Tag08"),

-- Weak Hero : Action, Drame
("Serie02", "Tag01"),
("Serie02", "Tag02"),

-- Kaiju no 8 : Animé, Science-Fiction
("Serie03", "Tag03"),
("Serie03", "Tag04"),

-- The Boys : Action, Horreur, Science-Fiction
("Serie04", "Tag01"),
("Serie04", "Tag04"),
("Serie04", "Tag06"),

-- Little Britain : Comédie
("Serie05", "Tag05"),

-- The Last Of Us : Horreur, Drame, Thriller
("Serie06", "Tag06"),
("Serie06", "Tag02"),
("Serie06", "Tag08"),

-- The Last Dance : Documentaire, Drame
("Serie07", "Tag07"),
("Serie07", "Tag02"),

-- Sherlock : Drame, Thriller
("Serie08", "Tag02"),
("Serie08", "Tag08");

-- Remplir la table epi_real
INSERT INTO epi_real (id_epi, id_real) VALUES
-- Agence Tous Risque
-- Saison 1
("Serie01_S1_EP01", "Real01"),
("Serie01_S1_EP02", "Real02"),
("Serie01_S1_EP03", "Real01"),
("Serie01_S1_EP04", "Real01"),
("Serie01_S1_EP04", "Real02"),
("Serie01_S1_EP05", "Real02"),
("Serie01_S1_EP06", "Real02"),
("Serie01_S1_EP07", "Real01"),
("Serie01_S1_EP08", "Real01"),
("Serie01_S1_EP09", "Real02"),
("Serie01_S1_EP10", "Real01"),
("Serie01_S1_EP10", "Real02"),
("Serie01_S1_EP11", "Real01"),
("Serie01_S1_EP12", "Real02"),

-- Saison 2
("Serie01_S2_EP01", "Real01"),
("Serie01_S2_EP02", "Real01"),
("Serie01_S2_EP03", "Real02"),
("Serie01_S2_EP04", "Real02"),
("Serie01_S2_EP05", "Real01"),
("Serie01_S2_EP06", "Real01"),
("Serie01_S2_EP07", "Real01"),
("Serie01_S2_EP07", "Real02"),
("Serie01_S2_EP08", "Real02"),
("Serie01_S2_EP09", "Real01"),
("Serie01_S2_EP10", "Real02"),
("Serie01_S2_EP11", "Real02"),
("Serie01_S2_EP12", "Real01"),

-- Saison 3
("Serie01_S3_EP01", "Real02"),
("Serie01_S3_EP02", "Real02"),
("Serie01_S3_EP03", "Real01"),
("Serie01_S3_EP04", "Real01"),
("Serie01_S3_EP05", "Real01"),
("Serie01_S3_EP05", "Real02"),
("Serie01_S3_EP06", "Real02"),
("Serie01_S3_EP07", "Real01"),
("Serie01_S3_EP08", "Real01"),
("Serie01_S3_EP09", "Real02"),
("Serie01_S3_EP10", "Real02"),
("Serie01_S3_EP11", "Real01"),
("Serie01_S3_EP12", "Real01"),
("Serie01_S3_EP12", "Real02");

-- Weak Hero
INSERT INTO epi_real (id_epi, id_real) VALUES
-- Saison 1
("Serie02_S1_EP01", "Real03"),
("Serie02_S1_EP02", "Real03"),
("Serie02_S1_EP03", "Real04"),
("Serie02_S1_EP04", "Real03"),
("Serie02_S1_EP05", "Real03"),
("Serie02_S1_EP06", "Real03"),
("Serie02_S1_EP07", "Real03"),
("Serie02_S1_EP08", "Real03"),
("Serie02_S1_EP08", "Real04"), 

-- Saison 2
("Serie02_S2_EP01", "Real04"),
("Serie02_S2_EP02", "Real04"),
("Serie02_S2_EP03", "Real04"),
("Serie02_S2_EP04", "Real04"),
("Serie02_S2_EP05", "Real04"),
("Serie02_S2_EP06", "Real04"),
("Serie02_S2_EP07", "Real04"),
("Serie02_S2_EP08", "Real04");

-- Kaiju no 8
INSERT INTO epi_real (id_epi, id_real) VALUES
("Serie03_S1_EP01", "Real05"),
("Serie03_S1_EP02", "Real05"),
("Serie03_S1_EP03", "Real05"),
("Serie03_S1_EP04", "Real05"),
("Serie03_S1_EP05", "Real05"),
("Serie03_S1_EP06", "Real05"),
("Serie03_S1_EP07", "Real05"),
("Serie03_S1_EP08", "Real05"),
("Serie03_S1_EP09", "Real05"),
("Serie03_S1_EP10", "Real05"),
("Serie03_S1_EP11", "Real05"),
("Serie03_S1_EP12", "Real05");


-- The Boys 
-- Saison 1
INSERT INTO epi_real (id_epi, id_real) VALUES
("Serie04_S1_EP01", "Real06"),
("Serie04_S1_EP01", "Real12"),
("Serie04_S1_EP02", "Real06"),
("Serie04_S1_EP03", "Real12"),
("Serie04_S1_EP04", "Real06"),
("Serie04_S1_EP04", "Real12"),
("Serie04_S1_EP05", "Real06"),
("Serie04_S1_EP06", "Real12"),
("Serie04_S1_EP07", "Real06"),
("Serie04_S1_EP08", "Real06"),
("Serie04_S1_EP08", "Real12"),

-- Saison 2
("Serie04_S2_EP01", "Real06"),
("Serie04_S2_EP02", "Real12"),
("Serie04_S2_EP03", "Real06"),
("Serie04_S2_EP03", "Real12"),
("Serie04_S2_EP04", "Real06"),
("Serie04_S2_EP05", "Real12"),
("Serie04_S2_EP06", "Real06"),
("Serie04_S2_EP07", "Real06"),
("Serie04_S2_EP07", "Real12"),
("Serie04_S2_EP08", "Real06"),

-- Saison 3
("Serie04_S3_EP01", "Real12"),
("Serie04_S3_EP01", "Real06"),
("Serie04_S3_EP02", "Real06"),
("Serie04_S3_EP03", "Real12"),
("Serie04_S3_EP04", "Real06"),
("Serie04_S3_EP05", "Real06"),
("Serie04_S3_EP05", "Real12"),
("Serie04_S3_EP06", "Real06"),
("Serie04_S3_EP07", "Real12"),
("Serie04_S3_EP08", "Real06"),
("Serie04_S3_EP08", "Real12");

-- Little Britain
-- Saison 1
INSERT INTO epi_real (id_epi, id_real) VALUES
("Serie05_S1_EP01", "Real07"),
("Serie05_S1_EP01", "Real08"),
("Serie05_S1_EP02", "Real08"),
("Serie05_S1_EP03", "Real07"),
("Serie05_S1_EP04", "Real07"),
("Serie05_S1_EP04", "Real08"),
("Serie05_S1_EP05", "Real07"), -- 
("Serie05_S1_EP06", "Real08"),
("Serie05_S1_EP07", "Real07"),
("Serie05_S1_EP08", "Real07"),
("Serie05_S1_EP08", "Real08"),

-- Saison 2
("Serie05_S2_EP01", "Real08"),
("Serie05_S2_EP02", "Real07"),
("Serie05_S2_EP02", "Real08"),
("Serie05_S2_EP03", "Real07"),
("Serie05_S2_EP04", "Real08"),
("Serie05_S2_EP05", "Real07"),
("Serie05_S2_EP06", "Real07"),
("Serie05_S2_EP06", "Real08"),

-- Saison 3
("Serie05_S3_EP01", "Real09"),
("Serie05_S3_EP02", "Real09"),
("Serie05_S3_EP03", "Real09"),
("Serie05_S3_EP04", "Real09"),
("Serie05_S3_EP05", "Real09"),
("Serie05_S3_EP06", "Real09");

-- The Last Of Us
-- Saison 1
INSERT INTO epi_real(id_epi, id_real) VALUES
("Serie06_S1_EP01", "Real11"),
("Serie06_S1_EP02", "Real11"),
("Serie06_S1_EP03", "Real11"),
("Serie06_S1_EP04", "Real11"),
("Serie06_S1_EP05", "Real11"),
("Serie06_S1_EP06", "Real11"),
("Serie06_S1_EP07", "Real11"),
("Serie06_S1_EP08", "Real11"),

-- Saison 2
("Serie06_S2_EP01", "Real10"),
("Serie06_S2_EP02", "Real10"),
("Serie06_S2_EP03", "Real10"),
("Serie06_S2_EP04", "Real10"),
("Serie06_S2_EP05", "Real10"),
("Serie06_S2_EP06", "Real10"),
("Serie06_S2_EP07", "Real10"),
("Serie06_S2_EP08", "Real10");

-- The Last Dance
-- Saison 1
INSERT INTO epi_real (id_epi, id_real) VALUES
("Serie07_S1_EP01", "Real12"),
("Serie07_S1_EP02", "Real12"),
("Serie07_S1_EP03", "Real12"),
("Serie07_S1_EP04", "Real12"),
("Serie07_S1_EP05", "Real12"),
("Serie07_S1_EP06", "Real12"),
("Serie07_S1_EP07", "Real12"),
("Serie07_S1_EP08", "Real12"),
("Serie07_S1_EP09", "Real12"),
("Serie07_S1_EP10", "Real12");

-- Sherlock
-- Saison 1
INSERT INTO epi_real (id_epi, id_real) VALUES
("Serie08_S1_EP01", "Real13"),
("Serie08_S1_EP02", "Real13"),
("Serie08_S1_EP03", "Real13"),

-- Saison 2
("Serie08_S2_EP01", "Real13"),
("Serie08_S2_EP02", "Real13"),
("Serie08_S2_EP03", "Real13"),

-- Saison 3
("Serie08_S3_EP01", "Real13"),
("Serie08_S3_EP02", "Real13"),
("Serie08_S3_EP03", "Real13"),

-- Saison 4
("Serie08_S4_EP01", "Real13"),
("Serie08_S4_EP02", "Real13"),
("Serie08_S4_EP03", "Real13");

-- Remplir la table saison_act
delete from saison_act;
-- Agence Tous Risque
-- Saison 1 de l'agence tous risque
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie01_S1", "Act01"),  
("Serie01_S1", "Act02"),  
("Serie01_S1", "Act03"),  
("Serie01_S1", "Act04");  

-- Saison 2 de l'agence tous risque
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie01_S2", "Act01"),
("Serie01_S2", "Act02"),
("Serie01_S2", "Act03"),
("Serie01_S2", "Act04");

-- Saison 3 de l'agence tous risque
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie01_S3", "Act01"),
("Serie01_S3", "Act02"),
("Serie01_S3", "Act04");

-- Saison 4 de l'agence tous risque
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie01_S4", "Act01"),
("Serie01_S4", "Act02"),
("Serie01_S4", "Act04");

-- Weak Hero
-- Saison 1 de Weak Hero
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie02_S1", "Act05"),
("Serie02_S1", "Act06"),
("Serie02_S1", "Act07"),
("Serie02_S1", "Act08"),
("Serie02_S1", "Act10"),
("Serie02_S1", "Act11");

-- Saison 2 de Weak Hero
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie02_S2", "Act05"),
("Serie02_S2", "Act06"),
("Serie02_S2", "Act07"),
("Serie02_S2", "Act08"),
("Serie02_S2", "Act09"),
("Serie02_S2", "Act10"),
("Serie02_S2", "Act11"),
("Serie02_S2", "Act12"),
("Serie02_S2", "Act13");

-- Kaiju no 8
-- Saison 1 de Kaiju no 8
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie03_S1", "Act14"),
("Serie03_S1", "Act15");

-- The Boys
-- Saison 1 de The Boys
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie04_S1", "Act16"),
("Serie04_S1", "Act17"),
("Serie04_S1", "Act18"),
("Serie04_S1", "Act19");

-- Saison 2 de The Boys
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie04_S2", "Act16"),
("Serie04_S2", "Act17"),
("Serie04_S2", "Act18"),
("Serie04_S2", "Act19");

-- Saison 3 de The Boys
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie04_S3", "Act16"),
("Serie04_S3", "Act17"),
("Serie04_S3", "Act18"),
("Serie04_S3", "Act19");

-- Little Britain
-- Saison 1 de Little Britain
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie05_S1", "Act20"),
("Serie05_S1", "Act21"),
("Serie05_S1", "Act23");

-- Saison 2 de Little Britain
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie05_S2", "Act20"),
("Serie05_S2", "Act21"),
("Serie05_S2", "Act22"),
("Serie05_S2", "Act23");

-- Saison 3 de Little Britain
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie05_S3", "Act20"),
("Serie05_S3", "Act21"),
("Serie05_S3", "Act22"),
("Serie05_S3", "Act23");

-- The Last Of Us 
-- Saison 1 de The Last of Us
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie06_S1", "Act24"),
("Serie06_S1", "Act25");

-- Saison 2 de The Last of Us
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie06_S2", "Act24"),
("Serie06_S2", "Act25");

-- The Last Dance
-- Saison 1 de The Last Dance
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie07_S1", "Act26"),
("Serie07_S1", "Act27"),
("Serie07_S1", "Act28");

-- Sherlock
-- Saison 1 de Sherlock
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie08_S1", "Act29"),
("Serie08_S1", "Act30"),
("Serie08_S1", "Act31"),
("Serie08_S1", "Act32");

-- Saison 2 de Sherlock
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie08_S2", "Act29"),
("Serie08_S2", "Act30"),
("Serie08_S2", "Act31"),
("Serie08_S2", "Act32"),
("Serie08_S2", "Act33");

-- Saison 3 de Sherlock
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie08_S3", "Act29"),
("Serie08_S3", "Act30"),
("Serie08_S3", "Act31"),
("Serie08_S3", "Act32"),
("Serie08_S3", "Act33"),
("Serie08_S3", "Act34");

-- Saison 4 de Sherlock
INSERT INTO saison_act (id_saison, id_act) VALUES
("Serie08_S4", "Act29"),
("Serie08_S4", "Act30"),
("Serie08_S4", "Act31"),
("Serie08_S4", "Act32"),
("Serie08_S4", "Act33"),
("Serie08_S4", "Act34");

describe acteur;
select * from saison_act;
describe episode;
describe realisateur;
describe saison;
describe serie;

