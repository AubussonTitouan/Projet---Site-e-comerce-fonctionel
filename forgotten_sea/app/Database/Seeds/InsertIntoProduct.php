<?php

namespace App\Database\Seeds;

use CodeIgniter\Database\Seeder;

class InsertIntoProduct extends Seeder
{
    public function run()
    {
        $products = [
            [
                'name' => 'Poisson-mandarin', 'price' => 26, 'category' => 1, 'stock' => 100, 'image' => 'image1.png',
                'description' => "Originaire du Pacifique occidental, ce poisson benthique est une véritable merveille de la nature avec ses motifs psychédéliques uniques. Dépourvu d'écailles, il secrète un mucus toxique pour se protéger. (Synchiropus splendidus)\n\nLieu de vie : Lagons abrités et récifs côtiers peu profonds.\nRégime alimentaire : Carnivore (petits crustacés, copépodes)."
            ],
            [
                'name' => 'Poisson-clown', 'price' => 28, 'category' => 1, 'stock' => 100, 'image' => 'image2.png',
                'description' => "Célèbre habitant des récifs, il vit en symbiose étroite avec les anémones de mer qui le protègent des prédateurs grâce à leurs tentacules urticants. Tous naissent mâles et le dominant devient femelle. (Amphiprion ocellaris)\n\nLieu de vie : Récifs coralliens de l'Indo-Pacifique, en association avec des anémones.\nRégime alimentaire : Omnivore (algues, zooplancton, restes de repas de l'anémone)."
            ],
            [
                'name' => 'Poisson-chirurgien bleu', 'price' => 45, 'category' => 1, 'stock' => 100, 'image' => 'image3.png',
                'description' => "Reconnaissable à son corps bleu électrique et sa queue jaune, il possède des épines tranchantes à la base de la queue. Il joue un rôle crucial en contrôlant la pousse des algues sur le récif. (Paracanthurus hepatus)\n\nLieu de vie : Pentes récifales externes exposées aux courants.\nRégime alimentaire : Herbivore (brouteur d'algues et de zooplancton)."
            ],
            [
                'name' => 'Poisson-ange empereur', 'price' => 85, 'category' => 1, 'stock' => 100, 'image' => 'image4.png',
                'description' => "Un chef-d'œuvre vivant. Les adultes ont des lignes horizontales bleues et jaunes, tandis que les juvéniles arborent des anneaux concentriques bleu foncé et blancs. (Pomacanthus imperator)\n\nLieu de vie : Récifs coralliens profonds et lagons, souvent près de grottes.\nRégime alimentaire : Omnivore (éponges, tuniciers, algues)."
            ],
            [
                'name' => 'Baliste-clown', 'price' => 95, 'category' => 1, 'stock' => 100, 'image' => 'image5.png',
                'description' => "Spectaculaire avec ses gros points blancs ventraux et sa bouche jaune. Très territorial, il n'hésite pas à défendre son nid avec agressivité. (Balistoides conspicillum)\n\nLieu de vie : Pentes récifales externes claires.\nRégime alimentaire : Carnivore (oursins, crustacés, mollusques)."
            ],
            [
                'name' => 'Poisson-lion', 'price' => 20, 'category' => 9, 'stock' => 100, 'image' => 'image6.png',
                'description' => "D'une beauté vénéneuse, ses longues épines dorsales injectent un puissant venin. Chasseur redoutable, il aspire ses proies en barrant la route avec ses nageoires pectorales. (Pterois volitans)\n\nLieu de vie : Récifs coralliens, lagons et désormais invasif dans l'Atlantique.\nRégime alimentaire : Carnivore prédateur (petits poissons, crustacés)."
            ],
            [
                'name' => 'Poisson-chauve-souris aux lèvres rouges', 'price' => 120, 'category' => 10, 'stock' => 100, 'image' => 'image7.png',
                'description' => "Une étrange créature qui semble maquillée. Mauvais nageur, il utilise ses nageoires pectorales adaptées pour 'marcher' maladroitement sur le fond marin. (Ogcocephalus darwini)\n\nLieu de vie : Fonds sableux profonds des îles Galapagos.\nRégime alimentaire : Carnivore (petits poissons, invertébrés)."
            ],
            [
                'name' => 'Poisson-perroquet bosseur', 'price' => 12, 'category' => 8, 'stock' => 100, 'image' => 'image8.png',
                'description' => "Le géant de la famille, avec une bosse frontale massive. Il broie le corail mort pour manger les algues, produisant des tonnes de sable blanc par an. (Bolbometopon muricatum)\n\nLieu de vie : Récifs coralliens extérieurs.\nRégime alimentaire : Herbivore/Corallivore (algues, polypes de corail)."
            ],
            [
                'name' => 'Murène ruban bleue', 'price' => 110, 'category' => 1, 'stock' => 100, 'image' => 'image9.png',
                'description' => "Ondulant comme un ruban, elle change de sexe et de couleur : noir (juvénile), bleu (mâle), jaune (femelle). Elle vit souvent cachée dans le sable ou les rochers. (Rhinomuraena quaesita)\n\nLieu de vie : Fonds sableux et débris coralliens.\nRégime alimentaire : Carnivore (petits poissons)."
            ],
            [
                'name' => 'Poisson-feuille', 'price' => 55, 'category' => 2, 'stock' => 100, 'image' => 'image10.png',
                'description' => "Maître du mimétisme, il oscille avec le courant pour imiter un débris végétal. Il mue régulièrement pour débarrasser sa peau des algues et parasites. (Taenianotus triacanthus)\n\nLieu de vie : Récifs coralliens et rocheux, souvent posé sur le substrat.\nRégime alimentaire : Carnivore à l'affût (crevettes, alevins)."
            ],
            [
                'name' => 'Poisson-coffre jaune', 'price' => 40, 'category' => 10, 'stock' => 100, 'image' => 'image11.png',
                'description' => "Une 'boîte' jaune à pois noirs, rigide et mignonne. En cas de stress intense, il peut libérer une toxine (ostracitoxine) mortelle pour tout l'aquarium. (Ostracion cubicus)\n\nLieu de vie : Lagons et récifs semi-abrités.\nRégime alimentaire : Omnivore (algues, éponges, mollusques)."
            ],
            [
                'name' => 'Poisson-globe', 'price' => 35, 'category' => 9, 'stock' => 100, 'image' => 'image12.png',
                'description' => "Capable de se gonfler d'eau pour effrayer les prédateurs. Il contient de la tétrodotoxine, un poison mortel sans antidote. (Arothron meleagris)\n\nLieu de vie : Récifs coralliens riches.\nRégime alimentaire : Omnivore (algues coralliennes, invertébrés à coquille)."
            ],
            [
                'name' => 'Girelle paon', 'price' => 15, 'category' => 1, 'stock' => 100, 'image' => 'image13.png',
                'description' => "Joyau de la Méditerranée aux couleurs chatoyantes. Hermaphrodite protogyne, les femelles peuvent devenir des mâles territoriaux très colorés. (Thalassoma pavo)\n\nLieu de vie : Fonds rocheux et herbiers de Posidonie.\nRégime alimentaire : Carnivore (petits crustacés, mollusques)."
            ],
            [
                'name' => 'Poisson zèbre', 'price' => 8, 'category' => 1, 'stock' => 100, 'image' => 'image14.png',
                'description' => "Petit poisson rayé, star des labos pour sa capacité à régénérer ses organes, y compris son cœur ! (Danio rerio)\n\nLieu de vie : Ruisseaux, canaux et rizières d'Asie du Sud.\nRégime alimentaire : Omnivore (zooplancton, insectes, algues)."
            ],
            [
                'name' => 'Poisson-archer', 'price' => 30, 'category' => 10, 'stock' => 100, 'image' => 'image15.png',
                'description' => "Tireur d'élite aquatique, il crache un jet d'eau puissant pour faire tomber les insectes posés sur la végétation hors de l'eau. (Toxotes jaculatrix)\n\nLieu de vie : Mangroves et estuaires d'eau saumâtre.\nRégime alimentaire : Carnivore (insectes, araignées)."
            ],

            [
                'name' => 'Dragon de mer feuillu', 'price' => 115, 'category' => 2, 'stock' => 100, 'image' => 'image16.png',
                'description' => "Ses extensions en forme de feuilles le rendent quasi invisible dans les algues. Emblème marin de l'Australie du Sud. (Phycodurus eques)\n\nLieu de vie : Prairies d'algues et récifs rocheux tempérés.\nRégime alimentaire : Carnivore (mysidacés, plancton)."
            ],
            [
                'name' => 'Hippocampe pygmée', 'price' => 180, 'category' => 2, 'stock' => 100, 'image' => 'image17.png',
                'description' => "Minuscule (2 cm), il vit exclusivement sur des gorgones (coraux) dont il imite parfaitement la couleur et les polypes. (Hippocampus bargibanti)\n\nLieu de vie : Sur les gorgones Muricella, entre 10 et 40m de fond.\nRégime alimentaire : Carnivore (zooplancton)."
            ],
            [
                'name' => 'Dragon bleu des mers', 'price' => 200, 'category' => 6, 'stock' => 100, 'image' => 'image18.png',
                'description' => "Nudibranche pélagique flottant à la surface. Il mange des physalies venimeuses et stocke leur venin pour se défendre. (Glaucus atlanticus)\n\nLieu de vie : Surface des océans tropicaux et tempérés (pleine mer).\nRégime alimentaire : Carnivore spécialisé (hydrozoaires comme la Physalie)."
            ],
            [
                'name' => 'Crevette mante paon', 'price' => 150, 'category' => 6, 'stock' => 100, 'image' => 'image19.png',
                'description' => "Un boxeur aux couleurs de l'arc-en-ciel. Ses pattes ravisseuses frappent si vite qu'elles créent une onde de choc capable de briser du verre. (Odontodactylus scyllarus)\n\nLieu de vie : Terriers en forme de U dans le sable ou le corail.\nRégime alimentaire : Carnivore (crabes, mollusques à coquille)."
            ],
            [
                'name' => 'Nudibranche Hypselodoris', 'price' => 65, 'category' => 6, 'stock' => 100, 'image' => 'image20.png',
                'description' => "Limace de mer aux couleurs néon avertissant de sa toxicité. Elle acquiert ses poisons en mangeant des éponges.\n\nLieu de vie : Récifs coralliens tropicaux.\nRégime alimentaire : Carnivore strict (éponges)."
            ],
            [
                'name' => 'Poulpe à anneaux bleus', 'price' => 86, 'category' => 9, 'stock' => 100, 'image' => 'image21.png',
                'description' => "Minuscule mais mortel. Ses anneaux bleus s'illuminent quand il est menacé. Sa morsure contient une neurotoxine paralysante. (Hapalochlaena)\n\nLieu de vie : Bassins de marée et récifs peu profonds.\nRégime alimentaire : Carnivore (crabes, crevettes)."
            ],
            [
                'name' => 'Méduse à crinière de lion', 'price' => 300, 'category' => 6, 'stock' => 100, 'image' => 'image22.png',
                'description' => "La plus grande méduse connue. Ses milliers de tentacules peuvent dépasser 30 mètres de long ! (Cyanea capillata)\n\nLieu de vie : Eaux froides et boréales, pleine eau.\nRégime alimentaire : Carnivore (zooplancton, petits poissons, autres méduses)."
            ],
            [
                'name' => 'Calmar vampire', 'price' => 500, 'category' => 5, 'stock' => 100, 'image' => 'image23.png',
                'description' => "Ni calmar ni pieuvre, fossile vivant des abysses. Il vit dans la zone sans oxygène et s'enveloppe dans sa cape noire hérissée d'épines. (Vampyroteuthis infernalis)\n\nLieu de vie : Abysses profonds (zone mésopélagique).\nRégime alimentaire : Détritivore (neige marine)."
            ],
            [
                'name' => 'Crabe samouraï', 'price' => 140, 'category' => 6, 'stock' => 100, 'image' => 'image24.png',
                'description' => "Sa carapace ressemble à un visage de samouraï en colère. La légende dit qu'ils portent l'âme des guerriers Heike. (Heikeopsis japonica)\n\nLieu de vie : Fonds sableux de la mer intérieure du Japon.\nRégime alimentaire : Omnivore/Charognard."
            ],
            [
                'name' => 'Crevette nettoyeuse', 'price' => 25, 'category' => 8, 'stock' => 100, 'image' => 'image25.png',
                'description' => "Le médecin du récif. Elle danse pour attirer les poissons et les débarrasser de leurs parasites et peaux mortes.\n\nLieu de vie : Stations de nettoyage sur le récif.\nRégime alimentaire : Détritivore/Parasitivore."
            ],
            [
                'name' => 'Homard poilu (Aegla)', 'price' => 160, 'category' => 6, 'stock' => 100, 'image' => 'image26.png',
                'description' => "Crustacé d'eau douce unique, couvert de soies denses. Endémique d'Amérique du Sud tempérée.\n\nLieu de vie : Rivières et ruisseaux d'eau douce oxygénée.\nRégime alimentaire : Omnivore (débris végétaux, petits invertébrés)."
            ],
            [
                'name' => 'Limace Chromodoris willani', 'price' => 55, 'category' => 6, 'stock' => 100, 'image' => 'image27.png',
                'description' => "Nudibranche bleu translucide aux détails scintillants. (Chromodoris willani)\n\nLieu de vie : Récifs coralliens de l'Indo-Pacifique.\nRégime alimentaire : Carnivore strict (éponges)."
            ],
            [
                'name' => 'Crapaud de mer', 'price' => 45, 'category' => 2, 'stock' => 100, 'image' => 'image28.png',
                'description' => "Poisson benthique rugueux qui 'chante' pour communiquer. (Opsanus beta)\n\nLieu de vie : Fonds vaseux et herbiers côtiers.\nRégime alimentaire : Carnivore opportuniste (crustacés, poissons)."
            ],
            [
                'name' => 'Poisson-grenouille', 'price' => 36, 'category' => 2, 'stock' => 100, 'image' => 'image29.png',
                'description' => "Marche sur le fond avec ses nageoires et pêche ses proies avec un leurre sur la tête. (Antennariidae)\n\nLieu de vie : Récifs, éponges et fonds détritiques immobiles.\nRégime alimentaire : Carnivore (poissons gobés entiers)."
            ],

            [
                'name' => 'Raie manta géante', 'price' => 200, 'category' => 3, 'stock' => 100, 'image' => 'image30.png',
                'description' => "Géante majestueuse (jusqu'à 7m) qui survole les récifs. Possède le plus gros cerveau des poissons. (Mobula birostris)\n\nLieu de vie : Eaux tropicales pélagiques et côtières.\nRégime alimentaire : Planctivore (filtreur)."
            ],
            [
                'name' => 'Requin-baleine', 'price' => 600, 'category' => 3, 'stock' => 100, 'image' => 'image31.png',
                'description' => "Le plus grand poisson du monde (18m). Un géant doux inoffensif. (Rhincodon typus)\n\nLieu de vie : Océans tropicaux chauds, surface.\nRégime alimentaire : Planctivore (filtreur de plancton et petits nectons)."
            ],
            [
                'name' => 'Grand requin-marteau', 'price' => 900, 'category' => 4, 'stock' => 100, 'image' => 'image32.png',
                'description' => "Reconnaissable à sa tête en 'T' qui améliore ses sens. Solitaire et nomade. (Sphyrna mokarran)\n\nLieu de vie : Eaux côtières tropicales et semi-océaniques.\nRégime alimentaire : Carnivore (préférence marquée pour les raies)."
            ],
            [
                'name' => 'Requin-tapis', 'price' => 150, 'category' => 2, 'stock' => 100, 'image' => 'image33.png',
                'description' => "Parfaitement camouflé sur le fond avec ses franges de peau. Il aspire les proies qui passent. (Orectolobus)\n\nLieu de vie : Fonds rocheux et récifs coralliens peu profonds.\nRégime alimentaire : Carnivore (poissons, crustacés, poulpes)."
            ],
            [
                'name' => 'Raie guitare', 'price' => 350, 'category' => 4, 'stock' => 100, 'image' => 'image34.png',
                'description' => "Mi-raie, mi-requin, une espèce ancienne sillonnant le sable. (Rhinobatos rhinobatos)\n\nLieu de vie : Fonds sableux côtiers.\nRégime alimentaire : Carnivore benthique (crustacés, mollusques)."
            ],
            [
                'name' => 'Mérou malabar', 'price' => 500, 'category' => 4, 'stock' => 100, 'image' => 'image35.png',
                'description' => "Colosse des récifs (150kg). Change de couleur selon l'humeur. (Epinephelus malabaricus)\n\nLieu de vie : Récifs coralliens, épaves, mangroves.\nRégime alimentaire : Carnivore vorace (poissons, crustacés, céphalopodes)."
            ],
            [
                'name' => 'Poisson-voilier du Pacifique', 'price' => 200, 'category' => 4, 'stock' => 100, 'image' => 'image36.png',
                'description' => "Le plus rapide des mers (110 km/h) avec sa voile dorsale. (Istiophorus platypterus)\n\nLieu de vie : Eaux pélagiques de surface (scat).\nRégime alimentaire : Carnivore (sardines, anchois, calamars)."
            ],

    
            [
                'name' => 'Baleine à bosse', 'price' => 950, 'category' => 7, 'stock' => 100, 'image' => 'image37.png',
                'description' => "Célèbre pour ses chants et ses sauts. Migratrice longue distance. (Megaptera novaeangliae)\n\nLieu de vie : Tous les océans (polaire en été, tropical en hiver).\nRégime alimentaire : Carnivore (Krill et petits poissons en bancs)."
            ],
            [
                'name' => 'Dauphin commun', 'price' => 650, 'category' => 7, 'stock' => 100, 'image' => 'image38.png',
                'description' => "Social, joueur et rapide. Motif en sablier sur les flancs. (Delphinus delphis)\n\nLieu de vie : Eaux tempérées et tropicales, souvent au large.\nRégime alimentaire : Carnivore (poissons de banc, calmars)."
            ],
            [
                'name' => 'Béluga', 'price' => 700, 'category' => 7, 'stock' => 100, 'image' => 'image39.png',
                'description' => "Le 'canari des mers', blanc pur avec un front flexible. (Delphinapterus leucas)\n\nLieu de vie : Eaux arctiques et subarctiques.\nRégime alimentaire : Carnivore benthique (poissons, crustacés, vers)."
            ],
            [
                'name' => 'Vaquantin (Vaquita)', 'price' => 600, 'category' => 7, 'stock' => 100, 'image' => 'image40.png',
                'description' => "Le cétacé le plus rare au monde, en danger critique. (Phocoena sinus)\n\nLieu de vie : Uniquement le nord du Golfe de Californie.\nRégime alimentaire : Carnivore (poissons benthiques, calmars)."
            ],
            [
                'name' => 'Baleine bleue', 'price' => 900, 'category' => 3, 'stock' => 100, 'image' => 'image41.png',
                'description' => "Le plus grand animal de tous les temps (30m, 170t). (Balaenoptera musculus)\n\nLieu de vie : Tous les océans, zones pélagiques.\nRégime alimentaire : Carnivore quasi-exclusif (Krill)."
            ],
            [
                'name' => 'Tortue imbriquée', 'price' => 450, 'category' => 10, 'stock' => 100, 'image' => 'image42.png',
                'description' => "Carapace aux écailles magnifiques. Aide les récifs en mangeant les éponges. (Eretmochelys imbricata)\n\nLieu de vie : Récifs coralliens tropicaux.\nRégime alimentaire : Spongivore (éponges marines)."
            ],
            [
                'name' => 'Poisson-trompette', 'price' => 80, 'category' => 2, 'stock' => 100, 'image' => 'image43.png',
                'description' => "Long et fin, il se cache derrière d'autres poissons pour chasser. (Aulostomus strigosus)\n\nLieu de vie : Récifs coralliens et rocheux.\nRégime alimentaire : Carnivore (petits poissons et crevettes aspirés)."
            ],
            [
                'name' => 'Sole commune', 'price' => 20, 'category' => 2, 'stock' => 100, 'image' => 'image44.png',
                'description' => "Poisson plat aux yeux du même côté, roi du camouflage sur le sable. (Solea solea)\n\nLieu de vie : Fonds sableux et vaseux côtiers.\nRégime alimentaire : Carnivore benthique (vers, mollusques, petits crustacés)."
            ],
            [
                'name' => 'Phalanger volant (Aquatique)', 'price' => 90, 'category' => 10, 'stock' => 100, 'image' => 'image45.png',
                'description' => "Marsupial planeur exotique. (Petaurus breviceps - Note: Espèce terrestre en réalité)\n\nLieu de vie : Forêts d'Australie et Nouvelle-Guinée.\nRégime alimentaire : Omnivore (sève, nectar, insectes)."
            ],
            [
                'name' => 'Poisson-disque', 'price' => 49, 'category' => 1, 'stock' => 100, 'image' => 'image46.png',
                'description' => "Le roi de l'Amazonie, rond et coloré. Nourrit ses petits avec son mucus. (Symphysodon)\n\nLieu de vie : Eaux calmes et acides du bassin amazonien.\nRégime alimentaire : Omnivore (larves d'insectes, petits crustacés, détritus)."
            ],
            [
                'name' => 'Poisson-hachette', 'price' => 15, 'category' => 5, 'stock' => 100, 'image' => 'image47.png',
                'description' => "Capable de voler hors de l'eau grâce à ses puissants muscles pectoraux. (Gasteropelecus)\n\nLieu de vie : Surface des rivières d'Amérique du Sud.\nRégime alimentaire : Carnivore insectivore (insectes de surface)."
            ],
            [
                'name' => 'Iguane marin', 'price' => 80, 'category' => 10, 'stock' => 100, 'image' => 'image48.png',
                'description' => "Seul lézard marin, plonge pour brouter. (Amblyrhynchus cristatus)\n\nLieu de vie : Côtes rocheuses des Galapagos.\nRégime alimentaire : Herbivore (algues marines)."
            ],
            [
                'name' => 'Poisson-dragon', 'price' => 75, 'category' => 5, 'stock' => 100, 'image' => 'image49.png',
                'description' => "Monstre des abysses avec des dents immenses et des photophores. (Stomias)\n\nLieu de vie : Eaux profondes (jusqu'à 1500m).\nRégime alimentaire : Carnivore (poissons et crustacés des profondeurs)."
            ],
            [
                'name' => 'Anguille électrique', 'price' => 28, 'category' => 9, 'stock' => 100, 'image' => 'image50.png',
                'description' => "Génère des chocs de 800V. (Electrophorus electricus)\n\nLieu de vie : Eaux douces et troubles d'Amazonie.\nRégime alimentaire : Carnivore (poissons, amphibiens)."
            ],

            [
                'name' => '100 Bouteille plastique', 'price' => 0.5 , 'category' => 11, 'stock' => 10000, 'image' => 'image51.png',
                'description' => "Pour chaque achat nous nous engageon à depoluer notre océan en le netoyant de 100 bouteilles"
            ],
            [
                'name' => 'Poisson-revenant', 'price' => 180, 'category' => 5, 'stock' => 100, 'image' => 'image52.png',
                'description' => "Crâne transparent avec des yeux tubulaires à l'intérieur. (Macropinna microstoma)\n\nLieu de vie : Zone mésopélagique du Pacifique Nord.\nRégime alimentaire : Carnivore (zooplancton, siphonophores)."
            ],
            [
                'name' => 'Grandgousier pélican', 'price' => 210, 'category' => 5, 'stock' => 100, 'image' => 'image53.png',
                'description' => "Mâchoire immense capable d'avaler des proies énormes. (Eurypharynx pelecanoides)\n\nLieu de vie : Eaux profondes tropicales et tempérées.\nRégime alimentaire : Carnivore (crustacés, poissons, céphalopodes)."
            ],
            [
                'name' => 'Baudroie abyssale', 'price' => 150, 'category' => 5, 'stock' => 100, 'image' => 'image54.png',
                'description' => "Poisson avec une lanterne luminescente sur le front. (Melanocetus johnsonii)\n\nLieu de vie : Abysses profonds de tous les océans.\nRégime alimentaire : Carnivore (poissons attirés par le leurre)."
            ],
            [
                'name' => 'Sinophore géant', 'price' => 185, 'category' => 5, 'stock' => 100, 'image' => 'image55.png',
                'description' => "Yeux en forme de globes verts orientés vers le haut. (Macropinna microstoma)\n\nLieu de vie : Eaux profondes du Pacifique Nord.\nRégime alimentaire : Zooplancton."
            ],
            [
                'name' => 'Requin-lutin', 'price' => 300, 'category' => 4, 'stock' => 100, 'image' => 'image56.png',
                'description' => "Requin rose préhistorique avec une mâchoire projetable. (Mitsukurina owstoni)\n\nLieu de vie : Talus continental et canyons sous-marins.\nRégime alimentaire : Carnivore (poissons, céphalopodes, crustacés)."
            ],
            [
                'name' => 'Requin-lézard', 'price' => 280, 'category' => 4, 'stock' => 100, 'image' => 'image57.png',
                'description' => "Ressemble à une anguille géante aux dents acérées. (Chlamydoselachus anguineus)\n\nLieu de vie : Eaux profondes de l'Atlantique et du Pacifique.\nRégime alimentaire : Carnivore (céphalopodes, poissons)."
            ],
            [
                'name' => 'Chimère éléphant', 'price' => 90, 'category' => 10, 'stock' => 100, 'image' => 'image58.png',
                'description' => "Museau en forme de trompe pour fouiller le sable. (Callorhinchus milii)\n\nLieu de vie : Eaux côtières du sud de l'Australie et N-Z.\nRégime alimentaire : Carnivore benthique (mollusques, invertébrés)."
            ],
            [
                'name' => 'Poisson-scie', 'price' => 400, 'category' => 4, 'stock' => 100, 'image' => 'image59.png',
                'description' => "Possède une lame dentée de plusieurs mètres de long. (Pristis pristis)\n\nLieu de vie : Eaux côtières tropicales, estuaires.\nRégime alimentaire : Carnivore (poissons, crustacés)."
            ],
            [
                'name' => 'Poisson-lune (Mola Mola)', 'price' => 350, 'category' => 3, 'stock' => 100, 'image' => 'image60.png',
                'description' => "Poisson plat et circulaire pesant jusqu'à 2 tonnes. (Mola mola)\n\nLieu de vie : Eaux tempérées et tropicales du monde entier.\nRégime alimentaire : Carnivore (méduses principalement)."
            ],
            [
                'name' => 'Velelle', 'price' => 40, 'category' => 6, 'stock' => 100, 'image' => 'image61.png',
                'description' => "Sorte de petite méduse rigide avec une voile naturelle. (Velella velella)\n\nLieu de vie : Surface des océans (pleuston).\nRégime alimentaire : Carnivore (plancton, œufs de poissons)."
            ],
            [
                'name' => 'Physalie', 'price' => 75, 'category' => 9, 'stock' => 100, 'image' => 'image62.png',
                'description' => "Très venimeuse, filaments bleus extrêmement longs. (Physalia physalis)\n\nLieu de vie : Surface des mers tropicales et subtropicales.\nRégime alimentaire : Carnivore (poissons, plancton)."
            ],
            [
                'name' => 'Crabe de vampire', 'price' => 110, 'category' => 6, 'stock' => 100, 'image' => 'image63.png',
                'description' => "Arthropode géant capable de briser des noix de coco. (Birgus latro)\n\nLieu de vie : Îles de l'océan Indien et Pacifique (terrestre).\nRégime alimentaire : Omnivore (noix de coco, fruits, charognes)."
            ],
            [
                'name' => 'Crevette pistolet', 'price' => 55, 'category' => 6, 'stock' => 100, 'image' => 'image64.png',
                'description' => "Créée une bulle de choc par cavitation sonore. (Alpheidae)\n\nLieu de vie : Récifs coralliens et herbiers.\nRégime alimentaire : Carnivore (petits poissons, crevettes)."
            ],
            [
                'name' => 'Poulpe Dumbo', 'price' => 190, 'category' => 5, 'stock' => 100, 'image' => 'image65.png',
                'description' => "Petit poulpe avec des nageoires en \"oreilles d'éléphant\". (Grimpoteuthis)\n\nLieu de vie : Grandes profondeurs (jusqu'à 4000m).\nRégime alimentaire : Carnivore (vers, bivalves, copépodes)."
            ],
            [
                'name' => 'Ver de Noël (Spirobranchus)', 'price' => 45, 'category' => 6, 'stock' => 100, 'image' => 'image66.png',
                'description' => "Ressemble à des mini-sapins colorés sur le corail. (Spirobranchus giganteus)\n\nLieu de vie : Récifs coralliens tropicaux (encrouté dans le corail).\nRégime alimentaire : Planctivore (filtreur)."
            ],
            [
                'name' => 'Poisson-perroquet arc-en-ciel', 'price' => 65, 'category' => 1, 'stock' => 100, 'image' => 'image67.png',
                'description' => "Éclatant, broie le corail avec son bec puissant. (Scarus guacamaia)\n\nLieu de vie : Récifs coralliens des Caraïbes.\nRégime alimentaire : Herbivore (algues sur coraux)."
            ],
            [
                'name' => 'Rascasse volante', 'price' => 70, 'category' => 9, 'stock' => 100, 'image' => 'image68.png',
                'description' => "Variante royale du poisson-lion avec de larges plumes. (Pterois)\n\nLieu de vie : Récifs de l'Indo-Pacifique.\nRégime alimentaire : Carnivore (petits poissons)."
            ],
            [
                'name' => 'Poisson-vache', 'price' => 50, 'category' => 10, 'stock' => 100, 'image' => 'image69.png',
                'description' => "Petit poisson rigide avec deux cornes sur la tête. (Lactoria cornuta)\n\nLieu de vie : Lagons et récifs coralliens.\nRégime alimentaire : Omnivore (algues, éponges, mollusques)."
            ],
            [
                'name' => 'Poisson-main rose', 'price' => 500, 'category' => 2, 'stock' => 100, 'image' => 'image70.png',
                'description' => "Marche sur le fond marin avec des nageoires-\"mains\". (Brachiopsilus dianthus)\n\nLieu de vie : Fonds benthiques de Tasmanie.\nRégime alimentaire : Carnivore (petits invertébrés)."
            ],
            [
                'name' => '500 Sac plastique', 'price' => 1, 'category' => 11, 'stock' => 10000, 'image' => 'image71.png',
                'description' => "Pour chaque achat de ce sac plastique nous nous engagons à nétoyer 500 déchet plastique qui polue nos océans"
            ],
            [
                'name' => 'Mouton de mer (Costasiella)', 'price' => 85, 'category' => 6, 'stock' => 100, 'image' => 'image72.png',
                'description' => "Minuscule limace qui photosynthétise comme une plante. (Costasiella kuroshimae)\n\nLieu de vie : Sur les algues Avrainvillea (Pacifique).\nRégime alimentaire : Herbivore (sève d'algues, photosynthèse par kleptoplastie)."
            ],
            [
                'name' => 'Narval', 'price' => 800, 'category' => 7, 'stock' => 100, 'image' => 'image73.png',
                'description' => "Possède une dent spiralée pouvant atteindre 3 mètres. (Monodon monoceros)\n\nLieu de vie : Eaux arctiques.\nRégime alimentaire : Carnivore (poissons plats, morues, calmars)."
            ],
            [
                'name' => 'Dugong', 'price' => 650, 'category' => 7, 'stock' => 100, 'image' => 'image74.png',
                'description' => "Paisible herbivore marin des eaux tropicales. (Dugong dugon)\n\nLieu de vie : Eaux côtières tropicales peu profondes.\nRégime alimentaire : Herbivore (phaanérogames marines)."
            ],
            [
                'name' => 'Poulpe mimétique', 'price' => 130, 'category' => 2, 'stock' => 100, 'image' => 'image75.png',
                'description' => "Imite la forme de raies, de serpents ou de soles. (Thaumoctopus mimicus)\n\nLieu de vie : Fonds sablo-vaseux d'Asie du Sud-Est.\nRégime alimentaire : Carnivore (crustacés, poissons)."
            ],
            [
                'name' => 'Coelacanthe', 'price' => 500, 'category' => 10, 'stock' => 100, 'image' => 'image76.png',
                'description' => "Espèce fossile vivante aux nageoires charnues. (Latimeria chalumnae)\n\nLieu de vie : Grottes sous-marines profondes.\nRégime alimentaire : Carnivore (poissons benthiques, céphalopodes)."
            ],
            [
                'name' => 'Poisson-ogre', 'price' => 160, 'category' => 5, 'stock' => 100, 'image' => 'image77.png',
                'description' => "Dents démesurées, vit dans le noir total des abysses. (Anoplogaster cornuta)\n\nLieu de vie : Eaux profondes (abysses).\nRégime alimentaire : Carnivore (crustacés, poissons)."
            ],
            [
                'name' => 'Poisson-trépied', 'price' => 140, 'category' => 5, 'stock' => 100, 'image' => 'image78.png',
                'description' => "Posé sur le fond grâce à 3 nageoires très longues. (Bathypterois grallator)\n\nLieu de vie : Fonds abyssaux.\nRégime alimentaire : Planctivore (attend que le courant apporte la nourriture)."
            ],
            [
                'name' => 'Requin-citron', 'price' => 280, 'category' => 4, 'stock' => 100, 'image' => 'image79.png',
                'description' => "Couleur jaunâtre pour se fondre dans les bancs de sable. (Negaprion brevirostris)\n\nLieu de vie : Eaux côtières tropicales.\nRégime alimentaire : Carnivore (poissons)."
            ],
            [
                'name' => 'Raie-léopard', 'price' => 220, 'category' => 3, 'stock' => 100, 'image' => 'image80.png',
                'description' => "Taches magnifiques, saute souvent hors de l'eau. (Aetobatus narinari)\n\nLieu de vie : Lagons et récifs coralliens.\nRégime alimentaire : Carnivore (mollusques, crustacés)."
            ],
            [
                'name' => 'Ange de mer (Limacina)', 'price' => 45, 'category' => 6, 'stock' => 100, 'image' => 'image81.png',
                'description' => "Minuscule mollusque transparent qui vole sous l'eau. (Clione limacina)\n\nLieu de vie : Eaux froides et polaires.\nRégime alimentaire : Carnivore (autres mollusques)."
            ],
            [
                'name' => 'Calmar géant', 'price' => 950, 'category' => 5, 'stock' => 100, 'image' => 'image82.png',
                'description' => "Prédateur mystérieux pouvant atteindre 13 mètres. (Architeuthis dux)\n\nLieu de vie : Océans profonds.\nRégime alimentaire : Carnivore (poissons profonds, autres calmars)."
            ],
            [
                'name' => 'Bénitier géant', 'price' => 180, 'category' => 6, 'stock' => 100, 'image' => 'image83.png',
                'description' => "Coquillage massif aux tissus colorés par des algues. (Tridacna gigas)\n\nLieu de vie : Récifs coralliens de l'Indo-Pacifique.\nRégime alimentaire : Photosymbiotique (algues zooxanthelles) et filtreur."
            ],
            [
                'name' => 'Orque', 'price' => 850, 'category' => 7, 'stock' => 100, 'image' => 'image84.png',
                'description' => "Super-prédateur noir et blanc très intelligent. (Orcinus orca)\n\nLieu de vie : Tous les océans.\nRégime alimentaire : Carnivore (poissons, phoques, baleines)."
            ],
            [
                'name' => 'Marsouin du Yangtsé', 'price' => 700, 'category' => 7, 'stock' => 100, 'image' => 'image85.png',
                'description' => "Espèce rare sans nageoire dorsale, d'eau douce. (Neophocaena asiaeorientalis)\n\nLieu de vie : Rivière Yangtsé (Chine).\nRégime alimentaire : Carnivore (poissons de rivière)."
            ],
            [
                'name' => 'Hippocampe feuille', 'price' => 120, 'category' => 2, 'stock' => 100, 'image' => 'image86.png',
                'description' => "Imitation parfaite des algues brunes flottantes. (Phycodurus eques)\n\nLieu de vie : Cotes sud de l'Australie.\nRégime alimentaire : Carnivore (plancton, mysidacés)."
            ],
            [
                'name' => 'Rascasse de Merlet', 'price' => 90, 'category' => 2, 'stock' => 100, 'image' => 'image87.png',
                'description' => "Camouflage complexe avec des lambeaux de peau. (Rhinopias aphanes)\n\nLieu de vie : Récifs coralliens du Pacifique.\nRégime alimentaire : Carnivore (poissons)."
            ],
            [
                'name' => 'Poisson-ballon géant', 'price' => 55, 'category' => 9, 'stock' => 100, 'image' => 'image88.png',
                'description' => "Se gonfle comme un ballon hérissé de piquants. (Arothron stellatus)\n\nLieu de vie : Récifs coralliens de l'Indo-Pacifique.\nRégime alimentaire : Omnivore (coraux, éponges, crustacés)."
            ],
            [
                'name' => 'Cône géographique', 'price' => 60, 'category' => 9, 'stock' => 100, 'image' => 'image89.png',
                'description' => "Coquillage mortel dont le venin paralyse instantanément. (Conus geographus)\n\nLieu de vie : Récifs coralliens.\nRégime alimentaire : Carnivore (petits poissons)."
            ],
            [
                'name' => 'Poisson-pierre', 'price' => 85, 'category' => 9, 'stock' => 100, 'image' => 'image90.png',
                'description' => "Immobilisme total, venin mortel sur les épines dorsales. (Synanceia verrucosa)\n\nLieu de vie : Fonds rocheux et coralliens peu profonds.\nRégime alimentaire : Carnivore (poissons)."
            ],
            [
                'name' => 'Labre nettoyeur', 'price' => 25, 'category' => 8, 'stock' => 100, 'image' => 'image91.png',
                'description' => "Établit des stations pour déparasiter les clients. (Labroides dimidiatus)\n\nLieu de vie : Stations de nettoyage sur les récifs.\nRégime alimentaire : Parasitivore (parasites, peaux mortes)."
            ],
            [
                'name' => 'Poisson-pilote', 'price' => 30, 'category' => 8, 'stock' => 100, 'image' => 'image92.png',
                'description' => "Accompagne les requins pour manger leurs miettes. (Naucrates ductor)\n\nLieu de vie : Eaux chaudes, en association avec des requins.\nRégime alimentaire : Omnivore (restes de repas, parasites)."
            ],
            [
                'name' => 'Rémora', 'price' => 35, 'category' => 8, 'stock' => 100, 'image' => 'image93.png',
                'description' => "Ventouse sur la tête pour voyager gratuitement. (Echeneis naucrates)\n\nLieu de vie : Eaux chaudes, fixé sur un hôte.\nRégime alimentaire : Omnivore (restes, parasites)."
            ],
            [
                'name' => 'Stomatopode zébré', 'price' => 75, 'category' => 6, 'stock' => 100, 'image' => 'image94.png',
                'description' => "Crevette mante aux rayures noires et blanches. (Lysiosquillina maculata)\n\nLieu de vie : Terriers dans le sable.\nRégime alimentaire : Carnivore (poissons)."
            ],
            [
                'name' => 'Limule', 'price' => 65, 'category' => 6, 'stock' => 100, 'image' => 'image95.png',
                'description' => "Sang bleu et carapace préhistorique en fer à cheval. (Limulus polyphemus)\n\nLieu de vie : Fonds sableux et vaseux côtiers.\nRégime alimentaire : Carnivore (vers, mollusques)."
            ],
            [
                'name' => 'Poisson-papillon', 'price' => 40, 'category' => 1, 'stock' => 100, 'image' => 'image96.png',
                'description' => "Nez allongé pour fouiller les pores des coraux. (Chelmon rostratus)\n\nLieu de vie : Récifs coralliens.\nRégime alimentaire : Carnivore (petits invertébrés)."
            ],
            [
                'name' => 'Idole des Maures', 'price' => 50, 'category' => 1, 'stock' => 100, 'image' => 'image97.png',
                'description' => "Nageoire dorsale en forme de long fouet blanc. (Zanclus cornutus)\n\nLieu de vie : Récifs coralliens et lagons.\nRégime alimentaire : Omnivore (éponges, algues, petits invertébrés)."
            ],
            [
                'name' => 'Tortue Luth', 'price' => 550, 'category' => 10, 'stock' => 100, 'image' => 'image98.png',
                'description' => "Peau cuirassée au lieu d'une carapace dure. (Dermochelys coriacea)\n\nLieu de vie : Haute mer (pélagique).\nRégime alimentaire : Carnivore (méduses)."
            ],
            [
                'name' => 'Serpent tricot rayé', 'price' => 95, 'category' => 9, 'stock' => 100, 'image' => 'image99.png',
                'description' => "Serpent marin aux anneaux bleus et noirs. (Laticauda colubrina)\n\nLieu de vie : Récifs coralliens et côtes rocheuses.\nRégime alimentaire : Carnivore (anguilles, congres)."
            ],
            [
                'name' => 'Blobfish', 'price' => 300, 'category' => 5, 'stock' => 100, 'image' => 'image100.png',
                'description' => "Masse gélatineuse adaptée aux pressions extrêmes. (Psychrolutes marcidus)\n\nLieu de vie : Grandes profondeurs (au large de l'Australie).\nRégime alimentaire : Carnivore opportuniste (mollusques, crabes)."
            ],
            [
                'name' => '1T De dechet platique', 'price' => 10, 'category' => 11, 'stock' => 10000, 'image' => 'image101.png',
                'description' => "Nous nous engageons à retirer 1T de dechet platique en plus lors de notre prochaine expedition"
            ],
        ];

        $this->db->table('product')->insertBatch($products);
    }
}