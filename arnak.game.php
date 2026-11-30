<?php
 /**
  *------
  * BGA framework: © Gregory Isabelli <gisabelli@boardgamearena.com> & Emmanuel Colin <ecolin@boardgamearena.com>
  * arnak implementation : © Adam Spanel <adam.spanel@seznam.cz>
  *
  * This code has been produced on the BGA studio platform for use on http://boardgamearena.com.
  * See http://en.boardgamearena.com/#!doc/Studio for more information.
  * -----
  *
  * arnak.game.php
  *
  * This is the main file for your game logic.
  *
  * In this PHP file, you are going to defines the rules of the game.
  *
  */
define ("NEXT_ROUND", 2);
define ("DECIDE_KEEP", 35);
define ("NEXT_ROUND_CONT", 36);
define ("NEXT_PLAYER", 3);
define ("END_ROUND", 4);
define ("SELECT_ACTION", 5);
define ("AFTER_MAIN", 6);
define ("TURN_END", 7);
define ("EVAL_LOCATION", 8);
define ("EVAL_CARD", 9);
define ("EVAL_PLANE", 10);
define ("MUST_DISCARD", 11);
define ("MUST_DISCARD_FREE", 12);
define ("IDOL_UPGRADE", 13);
define ("IDOL_ASSISTANT", 14);
define ("IDOL_EXILE", 15);
define ("IDOL_REFRESH", 16);
define ("EVAL_IDOL", 17);
define ("SITE_EFFECT", 18);
define ("RESEARCH_BONUS", 19);
define ("MUST_TRAVEL", 20);
define ("MAY_TRAVEL", 21);
define ("MAY_EXILE", 22);
define ("BUY_ART", 23);
define ("ART_WAIT_ARGS", 24);
define ("ART_DISCARD", 25);
define ("ART_DONE", 26);
define ("ART_EFFECT", 27);
define ("BUY_ITEM", 28);
define ("ART_SELECT_ASS", 29);
define ("ART_ACTIVATE_ASS", 37);
define ("ART_EARRING_SELECT_KEEP", 30);
define ("ART_EARRING_SELECT_TOPDECK", 31);
define ("ART_SELECT_EXILED", 32);
define ("MUST_DISCARD_SHELL", 33);
define ("MAY_DISCARD_SHELL", 34);
define ("CHECK_EXTRA_ACTION", 38);
define ("WAIT_IDOL_SLOT", 39);
define ("RESOLVING", 40);
define ("ASK_RESOURCE_UPGRADE", 41);


define ("BOOT", 1);
define ("SHIP", 2);
define ("CAR", 3);
define ("PLANE", 4);

define ("GLASS", 1);
define ("BOOK", 2);

require_once( "modules/card_effects.php" );
require_once( "modules/gamedata.php" );
require_once( "modules/sql_wrappers.php" );
require_once( "modules/resolver.php" );

class arnak extends  Bga\GameFramework\Table
{
  public array $material;

  function debugMode() {
    if ($this->getBgaEnvironment() == 'studio') {
      return 1;
    }
    return 0;
  }
  function __construct( )
  {
    // Your global variables labels:
    //  Here, you can assign labels to global variables you are using for this game.
    //  You can use any number of global variables with IDs between 10 and 99.
    //  If your game has options (variants), you also have to associate here a label to
    //  the corresponding ID in gameoptions.inc.php.
    // Note: afterwards, you can get/set the global variables with getGameStateValue/setGameStateInitialValue/setGameStateValue
    parent::__construct();

    $this->initGameStateLabels( array(
      "round" => 10,
      "start-player" => 11,
      "discount-coins" => 12,
      "discount-compass" => 13,
      "discount-tablet" => 14,
      "discount-arrowhead" => 15,
      "discount-jewel" => 16,
      "discount-boot" => 17,
      "discount-ship" => 18,
      "discount-car" => 19,
      "discount-plane" => 20,
      "guard-buffer" => 21,
      "discount-idol" => 22,
      "discount-idol_slot" => 23,
      "site-buffer" => 25,
      "special-research-done" => 26,
      "research-token-done" => 27,
      "research-curr-type" => 28,
      "art-active" => 29,
      "free-item-site-id" => 33,
      "art-active-assistant-gold" => 34,
      "research-statue-done" => 35,
      "art-active-assistant-players" => 36,

      //  "my_second_global_variable" => 11,
      //    ...
      //  "my_first_game_variant" => 100,
      //  "my_second_game_variant" => 101,
      //    ...
    ) );

    $this->gameData = new GameData($this);
    $this->sqlWrapper = new SqlWrapper($this);
  }

  /*
    setupNewGame:

    This method is called only once, when a new game is launched.
    In this method, you must setup the game according to the game rules, so that
    the game is ready to be played.
  */
  protected function setupNewGame( $players, $options = array() )
  {
    // Set the colors of the players with HTML color code
    // The default below is red/green/blue/orange/brown
    // The number of colors defined here must correspond to the maximum number of players allowed for the gams
    $gameinfos = $this->getGameinfos();
    $default_colors = $gameinfos['player_colors'];

    // Create players
    // Note: if you added some extra field on "player" table in the database (dbmodel.sql), you can initialize it there.
    $values = [];
    foreach ($players as $player_id => $player) {
      array_push($values, [
        "player_id" => $player_id,
        "player_color" => "'".array_shift($default_colors)."'",
        "player_canal" => "'".$player['player_canal']."'",
        "player_name" => "'".addslashes($player['player_name'])."'",
        "player_avatar" => "'".addslashes($player['player_avatar'])."'"
      ]);
    }
    $this->sqlWrapper->createPlayers($values);
    $this->reattributeColorsBasedOnPreferences($players, $gameinfos['player_colors']);
    $this->reloadPlayersBasicInfos();

    /************ Start the game initialization *****/

    // Init global values with their initial values
    $this->setGameStateInitialValue('round', 0);

    $this->setGameStateInitialValue("discount-coins", 0);
    $this->setGameStateInitialValue("discount-compass", 0);
    $this->setGameStateInitialValue("discount-tablet", 0);
    $this->setGameStateInitialValue("discount-arrowhead", 0);
    $this->setGameStateInitialValue("discount-jewel", 0);
    $this->setGameStateInitialValue("discount-boot", 0);
    $this->setGameStateInitialValue("discount-ship", 0);
    $this->setGameStateInitialValue("discount-car", 0);
    $this->setGameStateInitialValue("discount-plane", 0);
    $this->setGameStateInitialValue("discount-idol", 0);
    $this->setGameStateInitialValue("discount-idol_slot", 0);
    $this->setGameStateInitialValue('guard-buffer', -1);
    $this->setGameStateInitialValue('special-research-done', 0);
    $this->setGameStateInitialValue('research-token-done', 0);
    $this->setGameStateInitialValue('research-curr-type', 0);
    $this->setGameStateInitialValue('research-statue-done', 0);

    $this->sqlWrapper->initFeathers(array_keys($players));
    $this->sqlWrapper->unsetExtraAction();

    $this->initStat("player", "gained-coins", 0);
    $this->initStat("player", "gained-compass", 0);
    $this->initStat("player", "gained-tablet", 0);
    $this->initStat("player", "gained-arrowhead", 0);
    $this->initStat("player", "gained-jewel", 0);
    $this->initStat("player", "gained-idol", 0);
    $this->initStat("player", "idol-bonus", 0);
    $this->initStat("player", "idol-jewel", 0);
    $this->initStat("player", "idol-arrowhead", 0);
    $this->initStat("player", "idol-tablet", 0);
    $this->initStat("player", "idol-coins", 0);
    $this->initStat("player", "idol-card", 0);
    $this->initStat("player", "gained-item", 0);
    $this->initStat("player", "gained-art", 0);
    $this->initStat("player", "gained-card", 0);
    $this->initStat("player", "gained-draw", 0);
    $this->initStat("player", "exiled", 0);
    $this->initStat("player", "gained-fear", 0);
    $this->initStat("player", "discarded", 0);
    $this->initStat("player", "played", 0);
    $this->initStat("player", "cost-art", 0);
    $this->initStat("player", "cost-item", 0);
    $this->initStat("player", "guardians", 0);
    $this->initStat("player", "guardians-1", 0);
    $this->initStat("player", "guardians-2", 0);
    $this->initStat("player", "guardians-3", 0);
    $this->initStat("player", "guardians-4", 0);
    $this->initStat("player", "guardians-5", 0);
    $this->initStat("player", "sites-activated", 0);
    $this->initStat("player", "sites-activated-basic", 0);
    $this->initStat("player", "sites-activated-small", 0);
    $this->initStat("player", "sites-activated-big", 0);
    $this->initStat("player", "sites-discovered", 0);
    $this->initStat("player", "sites-discovered-small", 0);
    $this->initStat("player", "sites-discovered-big", 0);
    $this->initStat("player", "tokens-used", 0);
    $this->initStat("player", "book-step", 0);
    $this->initStat("player", "glass-step", 0);
    $this->initStat("player", "temple", 0);
    $this->initStat("player", "temple-bronze", 0);
    $this->initStat("player", "temple-silver", 0);
    $this->initStat("player", "temple-gold", 0);
    $this->initStat("player", "assistant-activated", 0);
    $this->initStat("player", "assistant-activated-silver", 0);
    $this->initStat("player", "assistant-activated-gold", 0);


    $coinGain = [0, 2, 1, 2, 1];
    $compassGain = [0, 0, 1, 1, 2];

    foreach($players as $playerId => $player) {
      $startDeck = [
        Basic::Funding_Car,
        Basic::Funding_Ship,
        Basic::Explore_Car,
        Basic::Explore_Ship,
        Basic::Fear,
        Basic::Fear
      ];

      shuffle($startDeck);
      $this->sqlWrapper->createCards($startDeck, $playerId, 'deck');

      $playerOrder = $this->sqlWrapper->getPlayerOrder($playerId);
      if ($playerOrder == 1) {
        $this->setGameStateValue("start-player", $playerId);
      }

      if ($this->debugMode()) {
        $this->sqlWrapper->increasePlayerResource($playerId, "coins", 50);
        $this->sqlWrapper->increasePlayerResource($playerId, "compass", 50);
        $this->sqlWrapper->increasePlayerResource($playerId, "tablet", 50);
        $this->sqlWrapper->increasePlayerResource($playerId, "arrowhead", 50);
        $this->sqlWrapper->increasePlayerResource($playerId, "jewel", 50);
        $this->sqlWrapper->increasePlayerResource($playerId, "idol", 4);
        $this->sqlWrapper->increasePlayerResource($playerId, "idol_slot", 4);
        $this->sqlWrapper->increasePlayerResource($playerId, "research_glass", 6);
        $this->sqlWrapper->increasePlayerResource($playerId, "research_book", 0);
      }
      else {
        $this->sqlWrapper->increasePlayerResource($playerId, "coins", $coinGain[$playerOrder]);
        $this->sqlWrapper->increasePlayerResource($playerId, "compass", $compassGain[$playerOrder]);
        $this->sqlWrapper->increasePlayerResource($playerId, "idol_slot", 4);
      }
    }
    $this->sqlWrapper->initPlayerEffects();

    $idolBonus = $this->createIdols();
    $this->createPositions(count($players), $idolBonus);
    $this->createBonusTokens(count($players));
    $this->sqlWrapper->createTempleTiles(count($players));
    $this->createGuardians();
    $this->createSites();
    $this->createCards();
    $this->createAssistants(count($players));

    // we need some player active for giveExtraTime()
    $this->activeNextPlayer();
    $this->activePrevPlayer();

  }

  function createPositions($numPlayers, $idolBonus) {
    $blocked = $this->rowSites(0);
    shuffle($blocked);
    array_pop($blocked);
    array_pop($blocked);
    $boardPositions = [];
    foreach($this->rowSites(0) as $siteId) {
      $numSlots = 1;
      if ($numPlayers == 4 || ($numPlayers == 3 && !in_array($siteId, $blocked))) {
        $numSlots = 2;
      }
      $boardPositions[$siteId] = ["numSlots" => $numSlots, "idol" => NULL];
    }
    foreach (range(1, 3) as $row) {
      foreach ($this->rowSites($row) as $siteId) {
        $boardPositions[$siteId] = ["numSlots" => 1, "idol" => array_pop($idolBonus)];
      }
    }
    $this->sqlWrapper->createBoardPositions($boardPositions);
  }

  function subsetCards($set, $type) {
    $cards = [];
    if ($type == "art") {
      $cards = array_map(function($num){return Artifact::from($num);}, array_keys($this->material[$set]["cards"]["art"]));
    }
    else if($type == "item") {
      $cards = array_map(function($num){return Item::from($num);}, array_keys($this->material[$set]["cards"]["item"]));
    }
    return $cards;
  }

  function createCards() {
    $cards = [];
    if ($this->debugMode()) {
      $cards = [];
      if ($this->surpriseShipment()) {
        $cards = [
          Artifact::Charmers_Flute,
          Artifact::Pathfinders_Mantle,
          Artifact::Mirror_Stone ,
          Artifact::Ruby_Pedestal,
          Artifact::Totem_of_Trade,

          Artifact::Waystones,
          Artifact::Turquoise_Statue,
          Artifact::Albaster_Statue,
          Artifact::Untainted_Ruby,
          Artifact::Sunstone_Amulet,

          Artifact::Cursed_Runes,
          Artifact::Guardians_Maw,
          Artifact::Sistrum,
          Artifact::Runechime,
          Artifact::Obsedian_Feathers,

          Artifact::Twinfaced_Oracle,
          Artifact::Ritual_Incense,
          Artifact::Stones_of_Mourning,
          Artifact::Coins_of_Mourning,
          Artifact::Beads_of_Mourning,

          Artifact::Lesser_Tribute_Altar,
          Artifact::Greater_Tribute_Altar,
          Artifact::Grand_Tribute_Altar,
          Artifact::Footprints_of_Artan,
          Artifact::Fins_of_Telkal,

          Artifact::Ominous_Chalice,
          Artifact::Ominous_Medaillon,
          Artifact::Ominous_Warpaint,
          Artifact::Wings_of_AraAnu,
          Artifact::The_Golden_Wing,

          Item::Motorboat,
          Item::Buggy,
          Item::Glider,
          Item::Digging_Knife,
          Item::Metal_Detector,

          Item::Hammer,
          Item::Surveyors_Set,
          Item::Stew_Pot,
          Item::Kitten,
          Item::Puppy,

          Item::Shipping_Crate,
          Item::Calendar,
          Item::Rope_Ladder,
          Item::Crossbow,
          Item::Stone_Rubbing,

          Item::Plaster_Casting,
          Item::Thermometer,
          Item::Llama,
          Item::Fancy_Tea_Set,
          Item::Idol_Research
        ];
      };

      $cards = array_merge($cards, [
        Artifact::Guardians_Ocarina,
        Artifact::Decorated_Horn,
        Artifact::Sacred_Drum,
        Artifact::Coconut_Flask,
        Artifact::Ancient_Wine,
        Artifact::Crystal_Earring,
        Artifact::Obsidian_Earring,
        Artifact::Pathfinders_Sandals,
        Artifact::Ornate_Hammer,
        Artifact::War_Mask,
        Artifact::Idol_of_AraAnu,
        Artifact::Inscribed_Blade,
        Artifact::Cleansing_Cauldron,
        Artifact::Treasure_Chest,
        Artifact::Monkey_Medallion,
        Artifact::War_Club,
        Artifact::Ritual_Dagger,

        Item::Sturdy_Boots,
        Item::Ostrich,
        Item::Sea_Turtle,
        Item::Aeroplane,
        Item::Hot_Air_Balloon,
        Item::Army_Knife,
        Item::Large_Backpack,
        Item::Fishing_Rod,
        Item::Precision_Compass,
        Item::Theodolite,
        Item::Hat,
        Item::Automobile,
        Item::Tent,
        Item::Revolver,
        Item::Bear_Trap,
        Item::Lantern,
        Item::Binoculars,
        Item::Dog,
        Item::Horse,
        Item::Pack_Donkey,
        Item::Machete
      ]);
    }
    else {
      foreach (["art", "item"] as $type) {
        $typeCards = [];
        $cardsBase = $this->subsetCards("base", $type);
        shuffle($cardsBase);
        $cardsExp = [];
        if ($this->surpriseShipment()) {
          $cardsExp = $this->subsetCards("surpriseShipment", $type);
        }
        $numBaseCardsAtStart = count($cardsBase) - floor(count($cardsBase) * $this->hackDistribution()/100);
        for ($i = 0; $i < $numBaseCardsAtStart; $i++) {
          array_push($typeCards, $cardsBase[$i]);
        }
        $typeCards = array_merge($typeCards, $cardsExp);
        shuffle($typeCards);
        for ($i = $numBaseCardsAtStart; $i < count($cardsBase); $i++) {
          array_push($typeCards, $cardsBase[$i]);
        }
        $cards = array_merge($cards, $typeCards);
      }
    }
    $this->sqlWrapper->createCards($cards, NULL, 'deck');
  }

  function createSites() {
    $bigLocationIds = [];
    if ($this->debugMode()) {
      $bigLocationIds = [7, 8, 1, 2, 3, 4, 5, 6];
    }
    else {
      $bigLocationIds = array_keys($this->material["base"]["sites"]["big"]);
      if ($this->surpriseShipment()) {
        $bigLocationIds = array_merge($bigLocationIds, array_keys($this->material["surpriseShipment"]["sites"]["big"]));
      }
      shuffle($bigLocationIds);
    }
    $this->sqlWrapper->createLocations($bigLocationIds, "big", true);

    $smallLocationIds = [];
    if ($this->debugMode()) {
      $smallLocationIds = [5, 7, 8, 9, 1, 2, 3, 4];
    }
    else {
      $smallLocations = $this->material["base"]["sites"]["small"];
      if ($this->surpriseShipment()) {
        unset($smallLocations[1]);
      }
      $smallLocationIds = array_keys($smallLocations);
      if ($this->surpriseShipment()) {
        $smallLocationIds = array_merge($smallLocationIds, array_keys($this->material["surpriseShipment"]["sites"]["small"]));
      }
      shuffle($smallLocationIds);
    }
    $this->sqlWrapper->createLocations($smallLocationIds, "small", true);

    $basicLocationIds = array_keys($this->material["base"]["sites"]["basic"]);
    $this->sqlWrapper->createLocations($basicLocationIds, "basic", false);
  }

  function createGuardians() {
    $guardianIds = [];
    shuffle($guardianIds);
    if ($this->debugMode()) {
      $guardianIds = [7, 8, 9, 1, 2, 3, 4];
    }
    else {
      $guardianIds = array_keys($this->material["base"]["guardians"]);
      shuffle($guardianIds);
    }
    $this->sqlWrapper->createGuardians($guardianIds);
  }

  function createAssistants($numPlayers) {
    $assistantIds = [];
    if ($this->debugMode()) {
      $assistantIds = [3, 8, 2, 10, 7, 4, 5, 6, 9, 1, 11, 12];
    }
    else {
      $assistantIds = array_keys($this->material["base"]["assistants"]);
      shuffle($assistantIds);
    }
    $stacks = [1 => [], 2 => [], 3 => [], 4 => []];
    if (!$this->birdTemple()) {
      for ($i = 0; $i < $numPlayers; ++$i) {
        array_push($stacks[4], array_shift($assistantIds));
      }
    }
    $numPerStack = $this->birdTemple() ? 4 : 3;
    for ($stackIdx = 1; $stackIdx <= 2; $stackIdx++) {
      for ($i = 0; $i < $numPerStack; $i++) {
        array_push($stacks[$stackIdx], array_shift($assistantIds));
      }
    }
    while(count($assistantIds) > 0) {
      array_push($stacks[3], array_shift($assistantIds));
    }
    $this->sqlWrapper->createAssistants($stacks);
  }

  function createIdols() {
    $idolBonus = [
    "coins", "coins", "coins",
    "compass", "compass", "compass",
    "tablet", "tablet", "tablet",
    "exile", "exile", "exile",
    "upgrade", "upgrade",
    "refresh", "refresh"
    ];
    shuffle($idolBonus);
    return $idolBonus;
  }

  function createBonusTokens($numPlayers) {
    $researchBonus = [
      "coins", "coins", "coins",
      "compass", "compass", "compass",
      "tablet", "tablet", "tablet",
      "exile", "exile", "exile",
      "card", "card", "card",
      "upgrade", "upgrade", "upgrade"
    ];
    shuffle($researchBonus);
    if ($this->birdTemple()) {
      switch($numPlayers) {
        case 2: $positionIds = [3, 4, 6, 7, 8, 10, 11, 14, 14]; break;
        case 3: $positionIds = [3, 4, 6, 7, 8, 10, 11, 12, 13, 14, 14, 14]; break;
        case 4: $positionIds = [3, 4, 5, 6, 7, 8, 9, 10, 11, 12, 13, 14, 14, 14, 14]; break;
      }
    }
    else {
      switch($numPlayers) {
        case 2: $positionIds = [3, 5, 6, 7, 11, 12, 13, 13, 14, 14]; break;
        case 3: $positionIds = [3, 4, 5, 6, 7, 11, 12, 13, 13, 13, 14, 14, 14]; break;
        case 4: $positionIds = [3, 4, 5, 6, 7, 9, 10, 11, 12, 13, 13, 13, 14, 14, 14, 14]; break;
      }
    }
    $this->sqlWrapper->createResearchTokens($positionIds, $researchBonus);
  }

  protected function getAllDatas() {
    $result = array();

    $resolver = new Resolver($this);
    
    
    $current_player_id = $this->getCurrentPlayerId();

    $result['players'] = $this->sqlWrapper->getAllPlayers();
    $feathers = $this->sqlWrapper->getAllFeathers();
    foreach ($this->loadPlayersBasicInfos() as $idPlayer => $infos) {
      $resources = &$result['players'][$idPlayer]["resources"];
      foreach ([BOOT, SHIP, CAR, PLANE] as $token) {
        $resources[$this->travelTokenTranslate($token)] = $resources[$token];
        unset($resources[$token]);
      }
      $result['players'][$idPlayer]['research']['feathers'] = $feathers[$idPlayer];

      if ($idPlayer == $current_player_id) {
        $result['players'][$idPlayer]["hand"] = $this->sqlWrapper->getPublicCards($idPlayer, 'hand');
        $result['players'][$idPlayer]["earring"] = $this->sqlWrapper->getPublicCards($idPlayer, 'earring');
        $result['players'][$idPlayer]["keep"] = $this->sqlWrapper->getPublicCards($idPlayer, 'keep');
      }
      if ($this->gamestate->getCurrentMainState()->name == "gameEnd") {
        $result["players"][$idPlayer]["scoreBreakdown"] = array();
        foreach(["research", "temple", "idols", "guardians", "cards", "fear"] as $category) {
          $result["players"][$idPlayer]["scoreBreakdown"][$category] = $this->score($category, $idPlayer);
        }
      }
      $result['players'][$idPlayer]["play"] = $this->sqlWrapper->getPublicCards($idPlayer, 'play');
      $result['players'][$idPlayer]["deck_amt"] = count($this->sqlWrapper->getPublicCards($idPlayer, 'deck'));
      $result['players'][$idPlayer]["hand_amt"] = count($this->sqlWrapper->getPublicCards($idPlayer, 'hand')) + count($this->sqlWrapper->getPublicCards($idPlayer, 'keep'));
      $result['players'][$idPlayer]["assistants"] = $this->sqlWrapper->getPlayerAssistants($idPlayer);
      $availableBoons = $this->sqlWrapper->getBoons($idPlayer, true);
      $usedBoons = $this->sqlWrapper->getBoons($idPlayer, false);
      $result['players'][$idPlayer]["boons"] = ["available" => $availableBoons, "used" => $usedBoons];
      $result['players'][$idPlayer]["resources"]["guardian"] = count($availableBoons) + count($usedBoons);

      $result['players'][$idPlayer]["effects"] = array_map(function($effect){return $effect->value;}, $this->sqlWrapper->getPlayerEffects($idPlayer));
    }

    $result['artSupply'] = $this->sqlWrapper->getPublicCards(null, 'supply', 'art');
    $result['itemSupply'] = $this->sqlWrapper->getPublicCards(null, 'supply', 'item');
    $result['itemDeck'] = count($this->sqlWrapper->getPublicCards(null, 'deck', 'item'));
    $result['itemExile'] = count($this->sqlWrapper->getPublicCards(null, 'discard', 'item'));
    $result['artDeck'] = count($this->sqlWrapper->getPublicCards(null, 'deck', 'art'));
    $result['artExile'] = count($this->sqlWrapper->getPublicCards(null, 'discard', 'art'));

    $result['round'] = $this->staffPosition();
    $result['sites'] = $this->sqlWrapper->getAllSites();

    $result['research_bonus'] = $this->sqlWrapper->getAllResearchBonus();
    $result['temple_tile'] = $this->sqlWrapper->getAllTempleTiles();
    foreach($result['research_bonus'] as $i => $bonus) {
      if ($bonus["track_pos"] == 14) {
        $result['research_bonus'][$i]["bonus_type"] = "hidden";
      }
    }
    $stackAmt = $this->birdTemple() ? 3 : 4;
    for ($stackId = 1; $stackId <= $stackAmt; ++$stackId) {
      $assistants = $this->sqlWrapper->getAssistantsStack($stackId);
      $result["assistants"][$stackId] = (count($assistants) > 0) ? $assistants[0] : [];
      $result["assistants"][$stackId]["deckHeight"] = count($assistants);
    }
    $result['bird_temple'] = $this->birdTemple();
    $result["turn_based"] = $this->bga->tableOptions->isTurnBased();
    $result['surprise_shipment'] = $this->surpriseShipment();
    $result['red_moon_staff'] = $this->redMoonStaff();
    $result['start_player'] = $this->getGameStateValue("start-player");

    $result['material'] = $this->gameData->mergedMaterial();
    $this->translateMaterialTravelSymbols($result['material']);

    return $result;
  }

  function translateMaterialTravelSymbols(&$material) {
    foreach (["art", "item", "basic"] as $type) {
      foreach ($material["cards"][$type] as $idx => $card) {
        $material["cards"][$type][$idx]["travel"] = $this->travelArrayTranslate($card["travel"]);
      }
    }
    foreach ($material["assistants"] as $num => $assistant) {
      foreach (["silver", "gold"] as $type) {
        if (isset($assistant[$type]["travel"])) {
          $material["assistants"][$num][$type]["travel"] = $this->travelArrayTranslate($assistant[$type]["travel"]);
        }
      }
    }
    foreach ($material["travelCost"] as $site => $travelsCost) {
      foreach ($travelsCost as $slot => $travelCost) {
        $material["travelCost"][$site][$slot] = $this->travelArrayTranslate($travelCost);
      }
    }
    foreach ($material["guardians"] as $num => $guardian) {
      foreach (["cost", "boon"] as $type) {
        if (isset($guardian[$type]["travel"])) {
          $material["guardians"][$num][$type]["travel"] = $this->travelArrayTranslate($guardian[$type]["travel"]);
        }
      }
    }
  }

  function travelArrayTranslate($tokens) {
    $ret = [];
    foreach ($tokens as $token) {
      array_push($ret, $this->travelTokenTranslate($token));
    }
    return $ret;
  }

  function travelTokenTranslate($token) {
    switch($token){
      case BOOT: return "boot";
      case SHIP: return "ship";
      case CAR: return "car";
      case PLANE: return "plane";
    }
  }

  function tokenTravelTranslate($token) {
    switch($token){
      case "boot": return BOOT;
      case "ship": return SHIP;
      case "car": return CAR;
      case "plane": return PLANE;
    }
  }

  function birdTemple() {
    return $this->bga->tableOptions->get(100) == 1;
  }

  function surpriseShipment() {
    return $this->bga->tableOptions->get(103) == 1;
  }

  function redMoonStaff() {
    return $this->bga->tableOptions->get(110) == 1;
  }

  function hackDistribution() {
    return $this->bga->tableOptions->get(130);
  }

  function staffPosition() {
    return ($this->debugMode() ? 3 : $this->getGameStateValue("round")); 
  }

  function displayDeck($playerId) {
    if (!$this->bga->tableOptions->isTurnBased()) {
      throw new BgaUserException("cannot show deck in real-time games");
    }
    $cards = $this->sqlWrapper->getPublicCards($playerId);
    shuffle($cards);
    $this->notifyPlayer($this->getCurrentPlayerId(), "deckDisplay", 'Displaying deck of ${player_name}', array(
      "player_name" => $this->loadPlayersBasicInfos()[$playerId]["player_name"],
      "player_id" => $this->loadPlayersBasicInfos()[$playerId]["player_id"],
      "cards" => $cards
    ));
    //throw new BgaUserException("display deck for $playerId");
  }

  function displayDiscard() {
    $cards = $this->sqlWrapper->getPublicCards(NULL, 'discard', 'item');
    shuffle($cards);
    $this->notifyPlayer($this->getCurrentPlayerId(), "deckDisplay", 'Displaying discarded items', array(
      "cards" => $cards
    ));
  }

  function drawCard($playerId, $bottom = false, $position = "hand") {
    $cards = $this->sqlWrapper->getCards($playerId, 'deck');
    if (count($cards) == 0) {
      $this->notifyAllPlayers("cantDraw", clienttranslate('${player_name} cannot draw a card because their deck is empty'),
      array ('player_id' => $playerId,
        'player_name' => $this->loadPlayersBasicInfos()[$playerId]['player_name']
        )
      );
      return false;
    }

    $card = $bottom ? end($cards) : $cards[0];

    $message = "";
    if ($bottom) {
      $message = clienttranslate('${playerName} draws a card${bottom}.');
    }
    else if ($position == "earring") {
      $message = clienttranslate('${playerName} draws a card for the earring');
    }

    $notif = [
      ["msg" => clienttranslate('You draw ${cardName}'), "top" => !$bottom],
      ["msg" => $message, "bottom" => ($bottom?clienttranslate(" from the bottom of their deck"):""), "top" => !$bottom]
    ];
    $this->sqlWrapper->moveCard($card, $playerId, $position, $notif);

    $this->undoSavePoint();
    $this->incStat(1, "gained-draw", $playerId);
    return true;
  }
  function selectCard($cardId) {
    $this->checkAction("selectCard");
    $playerId = $this->getActivePlayerId();
    switch($this->gamestate->getCurrentMainState()->name) {
      case "artEarringSelectKeep":
        $card = $this->sqlWrapper->getCardFromId($cardId, $this->getActivePlayerId());
        if (!$card || $card["position"] != 'earring') {
          throw new BgaUserException(clienttranslate("You must discard one of the cards drawn with the earring"));
        }

        $notif = [["msg" => clienttranslate('You keep ${cardName} in your hand')], ["msg" => clienttranslate('${playerName} keeps 1 card in hand')]];
        $this->sqlWrapper->moveCard($card, $this->getActivePlayerId(), 'hand', $notif);
        $artActive = $this->getGameStateValue("art-active");
        if ($artActive >= 0 && Artifact::from($artActive) == Artifact::Crystal_Earring) {
          $this->gamestate->nextState("selectTopdeck");
        }
        else {
          $this->artDone();
        }
        break;
      case "artEarringSelectTopdeck":
        $cardToSelect = $this->sqlWrapper->getCardFromId($cardId, $this->getActivePlayerId());
        if (!$cardToSelect || $cardToSelect["position"] != 'earring') {
          throw new BgaUserException(clienttranslate("You must discard one of the cards drawn with the earring"));
        }
        $this->putCardToDeck($cardId, true, true);
        $this->artDone();
        break;
    }
  }
  function cancelEarring() {
    $this->checkAction("cancelEarring");
    $this->artDone();
  }
  function playCard($cardId, $arg = "") {

    $playerId = $this->getCurrentPlayerId();
    $this->checkAction("playCard");
    $cardToPlay = $this->sqlWrapper->getCardFromId($cardId, $playerId);
    if (!$cardToPlay) {
      throw new BgaUserException("Invalid use of this card");
    }
    $cardInfo = $cardToPlay["info"];
    $cardPosition = $cardToPlay["position"];
    if ($cardInfo->type() == "art" && $cardPosition == "hand") {
      $this->gainResource("tablet", $playerId, -1, array("component" => "card", "arg" => $cardId));
    }
    if ($this->gamestate->getCurrentMainState()->name == "researchBonus") {

      $legal = $this->currentSpecialResearch() == "free-art" &&
      ($cardInfo->type() == "art" && $cardPosition == "supply");
      if (!$legal) {
        throw new BgaUserException(clienttranslate("Cannot play that artifact during this research"));
      }
    }
    $inhand = $cardPosition == "hand";
    $artActive = $this->getGameStateValue("art-active");
    $supplyArtWaited = $cardPosition == "play" && $cardInfo->type() == "art" && $artActive >=0 && $cardInfo == Artifact::from($artActive);
    if (!$inhand && !$supplyArtWaited) {
      throw new BgaUserException(clienttranslate("Invalid attempt to play a card"));
    }

    $notif = $inhand ? [["msg" => clienttranslate('${playerName} plays ${cardName}')]] : [];

    $this->sqlWrapper->moveCard($cardToPlay, $playerId, 'play', $notif);

    if (!$inhand) {
      $this->setGameStateValue("art-active", -1);
    }
    (new CardEffects($this, $this->getActivePlayerId())) -> cardEffect($cardInfo, $cardId, $arg, $inhand);
    $this->incStat(1, "played", $playerId);
  }
  function artDone() {
    $toDiscard = $this->sqlWrapper->getCards($this->getActivePlayerId(), 'earring');
    foreach($toDiscard as $card) {
      $this->discardCard($card["id"]);
    }
    $this->setGameStateValue("art-active", -1);
    $this->gamestate->nextState("artDone");

    if ($this->researchDone()) {
      $this->gamestate->nextState("allDone");
    }
    else {
      $this->gamestate->nextState("researchRemains");
    }
  }
  function buyCard($cardId, $payment = [], $top = false, $mainAction = true, $activation = NULL, $intoHandNoEffect = false) {
    $cardBought = $this->sqlWrapper->getCardFromId($cardId);
    $cardInfo = $cardBought["info"];
    if ($cardBought["position"] != 'supply') {
      throw new BgaUserException(clienttranslate($cardInfo->type()." card cannot be bought"));
    }

    $player = $this->getActivePlayerId();
    if (is_null($activation)) {
      if ($cardInfo->type() == "art") {
        $this->checkAction("buyArt");
      }
      else if ($cardInfo->type() == "item") {
        $this->checkAction("buyItem");
      }
      else {
        throw new BgaUserException(clienttranslate($cardInfo->type()." card cannot be bought"));
      }
      $activation = ["type" => "player"];
    }
    $amt = $this->gameData->cardCost($cardInfo);
    $resName = $cardInfo->type() == "item" ? "coins" : "compass";
    $cardSpecial = $this->gameData->cardSpecial($cardInfo);
    if (!is_null($cardSpecial) && isset($cardSpecial["mixedCost"]) && $cardSpecial["mixedCost"]) {
      $resName = "mixed";
    }

    if ($this->gamestate->getCurrentMainState()->name == "researchBonus") {
      if ($this->currentSpecialResearch() == "free-art") {
        $this->setGameStateValue("special-research-done", 1);
        $this->notifyAllPlayers("freeArt", clienttranslate('${player_name} gets the artifact for free'), array("player_name" => $this->getActivePlayerName()));
      }
      else {
        throw new BgaUserException("Cannot buy an artifact right now");
      }
    }
    else if ($this->gamestate->getCurrentMainState()->name == "evalPlane") {
      $this->notifyAllPlayers("planeFree", clienttranslate('The card is free thanks to the location'), array());
    }
    else {
      $discounts = [
        "coins" => $this->getGameStateValue("discount-coins"),
        "compass" => $this->getGameStateValue("discount-compass")
      ];
      $toPay = [];
      if ($resName == "mixed") {
        $amtNeeded = max(0, $amt - $discounts["coins"] - $discounts["compass"]);
        if ($amtNeeded > 0 && (!isset($payment["coins"]) || !isset($payment["compass"]) || ($payment["coins"] + $payment["compass"] != $amtNeeded))) {
          $params = ["cost" => $amtNeeded, "cardId" => $cardId, "activation" => $activation];
          throw new BgaUserException(JSON_ENCODE(["mixedCost" => $params]));
        }
        foreach ($payment as $payResName => $payAmt) {
          $resToPayAmt = min($amt, $payAmt + $discounts[$payResName]);
          if ($resToPayAmt > 0) {
            $toPay[$payResName] = $resToPayAmt;
          }
        }
      }
      else {
        $toPay[$resName] = $amt;
      }

      foreach ($toPay as $resToPay => $amtToPay) {
        $this->gainResource($resToPay, $player, -$amtToPay, array("component" => "card", "arg" => $cardId));
      }
    }
    if ($cardInfo->type() == "art" && !$intoHandNoEffect) {
      $notif = [["msg" => clienttranslate('${playerName} plays ${cardName}')]];
      $this->sqlWrapper->moveCard($cardBought, $player, 'play', $notif);

      $clientArgs = true;
      if ($cardInfo == Artifact::Ceremonial_Rattle && count($this->sqlWrapper->getPlayerAssistants($player)) == 0) {
        $clientArgs = false;
      }

      if( $cardInfo == Artifact::Traders_Scales ||
          $cardInfo == Artifact::Traders_Coins ||

          $cardInfo == Artifact::War_Mask ||
          $cardInfo == Artifact::Treasure_Chest ||
          $cardInfo == Artifact::Serpents_Gold ||
          $cardInfo == Artifact::Serpent_Idol ||
          $cardInfo == Artifact::Hunting_Arrows ||
          $cardInfo == Artifact::Coconut_Flask ||
          $cardInfo == Artifact::Cleansing_Cauldron ||
          $cardInfo == Artifact::Ancient_Wine ||
          $cardInfo == Artifact::Ornate_Hammer ||
          $cardInfo == Artifact::Stone_Jar ||
          $cardInfo == Artifact::Passage_Shell ||
          $cardInfo == Artifact::Stone_Key ||
          $cardInfo == Artifact::Guiding_Stone ||
          $cardInfo == Artifact::Runes_of_the_Dead ||
          $cardInfo == Artifact::Ruby_Pedestal ||
          $cardInfo == Artifact::Untainted_Ruby ||
          $cardInfo == Artifact::Obsedian_Feathers ||
          $cardInfo == Artifact::Twinfaced_Oracle || 
          $cardInfo == Artifact::Ritual_Incense ||
          $cardInfo == Artifact::Stones_of_Mourning ||
          $cardInfo == Artifact::Coins_of_Mourning ||
          $cardInfo == Artifact::Lesser_Tribute_Altar ||
          $cardInfo == Artifact::Greater_Tribute_Altar ||
          $cardInfo == Artifact::Grand_Tribute_Altar ||
          $cardInfo == Artifact::Footprints_of_Artan ||
          $cardInfo == Artifact::Fins_of_Telkal ||
          $cardInfo == Artifact::Wings_of_AraAnu ||
          $cardInfo == Artifact::The_Golden_Wing ) {
        $clientArgs = false;
      }
      if ($clientArgs) {
        $this->setGameStateValue("art-active", $cardInfo->value);
        $this->gamestate->nextState("artWaitArgs");

      }
      else {
        (new CardEffects($this, $this->getActivePlayerId())) -> cardEffect($cardInfo, $cardId);
      }
    }
    else {
      if ($intoHandNoEffect) {
        $this->putCardToHand($cardId);
      }
      else {
        $this->putCardToDeck($cardId, $top, false);
      }

      if ($mainAction) {
        $this->gamestate->nextState("main_action_done");
      }
    }

    //$this->refillCards();
    $this->incStat(1, "gained-card", $player);
    $this->incStat(1, "gained-".$cardInfo->type(), $player);
    $this->resetDiscount();
    $siteId = $this->getGameStateValue("guard-buffer");
    if ($siteId > -1) {
      $this->placeGuard($siteId);
    }
  }
  function cancelBuy()
  {
    $this->checkAction("cancelBuy");
    if ($this->gamestate->getCurrentMainState()->name == "buyArt") {
      $type = "art";
    }
    else if ($this->gamestate->getCurrentMainState()->name == "buyItem") {
      $type = "item";
    }
    $this->unRefillCards();
    $this->gamestate->nextState("main_action_done");
    $this->resetDiscount();
  }
  function putCardToDeck($cardId, $top, $secret) {
    $player = $this->getCurrentPlayerId();
    $card = $this->sqlWrapper->getCardFromId($cardId);

    $notif = [];
    $position_notif = $top ? clienttranslate("top") : clienttranslate("bottom");
    if ($secret) {
      array_push($notif, ["msg" => clienttranslate('You put ${cardName} to the ${position} of your deck'), "position" => $position_notif, "top" => $top]);
      array_push($notif, ["msg" => clienttranslate('${playerName} puts a card to the ${position} of their deck'), "position" => $position_notif, "top" => $top]);
    }
    else {
      array_push($notif, ["msg" => clienttranslate('${playerName} puts ${cardName} to the ${position} of their deck'), "position" => $position_notif, "top" => $top]);
    }
    $this->sqlWrapper->moveCard($card, $player, 'deck', $notif, !$top);
  }
  function putCardToHand($cardId) {
    $player = $this->getCurrentPlayerId();
    $card = $this->sqlWrapper->getCardFromId($cardId);
    $notif = [["msg" => clienttranslate('${playerName} puts ${cardName} into their hand')]];
    $this->sqlWrapper->moveCard($card, $player, 'hand', $notif);
  }
  function getFromExile($cardId) {
    $this->checkAction("selectExileCard");
    $artActive = $this->getGameStateValue("art-active");
    if ($artActive >= 0 && Artifact::from($artActive) != Artifact::Ornate_Hammer) {
      throw new BgaUserException("Weird, you are trying to get card from exile without the hammer");
    }
    $card = $this->sqlWrapper->getCardFromId($cardId);
    if ($card["position"] != 'discard' || $card["info"]->type() != 'item') {
      throw new BgaUserException("Invalid card, it must be picked from exile");
    }
    $this->putCardToDeck($cardId, false, false);
    $this->artDone();
  }
  function activeArt() {
    $num = $this->getGameStateValue("art-active");
    return array("num" => $num, "id" => $this->sqlWrapper->getCardId('art',$num));
  }
  function activeAssArgs() {
    return array(
      "gold" => ($this->getGameStateValue("art-active-assistant-gold") > 0),
      "players" => ($this->getGameStateValue("art-active-assistant-players") > 0)
    );
  }
  function freeItemFallback () {
    $siteId = $this->getGameStateValue("free-item-site-id");
    $gains = $this->gameData->siteEffects("small", $siteId);
    $resources = [];
    if (isset($gains["buyfreeitem"])) {
      $resources = $gains["buyfreeitem"];
    }
    return $resources;
  }

  function researchLeft() {
    $result = array();
    $playerId = $this->getActivePlayerId();
    if ($this->getGameStateValue("special-research-done") == 0) {
      $result["special"] = $this->currentSpecialResearch();
      if ($result["special"] == "assistant-special") {
        $result["_private"]["active"]["special_assistants"] = $this->sqlWrapper->getAssistantsStack(4);
      }
    }
    if ($this->getGameStateValue("research-token-done") == 0) {
      $playerResearch = $this->sqlWrapper->getPlayerResearch($playerId);
      $space = $playerResearch["research_".$this->researchType()];
      $result["token"] = $space;
      if( $space == 14 ) {
        $result["_private"]["active"]["tokens_left"] = $this->sqlWrapper->getResearchBonus($space);
      }
    }

    if ($this->getGameStateValue("research-statue-done") == 0) {
      $result["statue"] = true;
    }

    return $result;
  }
  function clientDiscardCard($cardId) {
    $this->checkAction("discard");
    $this->discardCard($cardId);
  }
  function discardCard($cardId) {
    $playerId = $this->getActivePlayerId();
    $card = $this->sqlWrapper->getCardFromId($cardId, $playerId);
    if (!$card || ($card['position'] != 'hand' && $card['position'] != 'earring')) {
      throw new BgaUserException("Invalid attempt to discard a card.");
    }
    $notif = [["msg" => clienttranslate('${playerName} discards ${cardName}')]];
    $this->sqlWrapper->moveCard($card, $playerId, 'play', $notif);

    $name = $this->gamestate->getCurrentMainState()->name;
    if ($name === "mustDiscard" || $name === "mustDiscardFree" || $name === "mayDiscard") {
      $this->gamestate->nextState("discard_done");
    }
    if ($name === "mayDiscard") {
      $this->setGameStateValue("art-active", -1);
    }
    $this->incStat(1, "discarded", $playerId);
  }

  function refillCards() {
    $round = $this->staffPosition();
    foreach(["art", "item"] as $i => $cardType) {
      $limit = $cardType == "art" ? $round : 6 - $round;
      while (count($this->sqlWrapper->getCards(null, 'supply', $cardType)) < $limit && $this->revealCard($cardType));
    }
  }
  function cardTypeText($type) {
    return array(
      "fear" => clienttranslate("fear"),
      "art" => clienttranslate("artifact"),
      "item" => clienttranslate("item"),
    )[$type];
  }
  function revealCard($type) {
    $cards = $this->sqlWrapper->getCards(null, 'deck', $type);
    if (count($cards) == 0) {
      $this->notifyAllPlayers("outOfCards", clienttranslate('There are no more cards of type ${type} to deal'), array("type" => $type, 'i18n' => ['type'] ));
      return false;
    }
    $newCard = $cards[0];

    $notif = [["msg" => clienttranslate('New ${cardTypeText} ${cardName} is revealed'), "cardTypeText" => $this->cardTypeText($newCard["info"]->type())]];
    $this->sqlWrapper->moveCard($newCard, null, 'supply', $notif);

    if ($this->sqlWrapper->getPlayersPassedStatus()["active"] > 0) {
      $this->undoSavePoint();
    }
    return true;
  }
  function unRefillCards() {
    $round = $this->staffPosition();
    foreach(["art", "item"] as $i => $cardType) {
      $limit = $cardType == "art" ? $round : 6 - $round;
      while (count($cards = $this->sqlWrapper->getCards(null, 'supply', $cardType)) > $limit) {
        $lastCard = end($cards);
        $notif = [["msg" => clienttranslate('Card ${cardName} is put back on top of ${cardTypeText} deck'), "cardTypeText" => $this->cardTypeText($lastCard["info"]->type())]];
        $this->sqlWrapper->moveCard($lastCard, null, 'deck', $notif, false);
      }
    }
  }
  function exileStaffCards() {
    foreach(["art", "item"] as $i => $type) {
      $cards = $this->sqlWrapper->getCards(null, 'supply', $type);
      if (count($cards) == 0) {
        continue;
      }

      $num = min(count($cards), $this->redMoonStaff() ? 2 : 1);
      for ($i = 0; $i < $num; $i++) {
        $notif = [["msg" => clienttranslate('Removing ${cardName} from the supply')]];
        $this->sqlWrapper->moveCard($cards[$i], null, 'discard', $notif);
      }
    }
  }

  function idolBonus($bonusName) {
    $this->checkAction("useIdol");
    $playerId = $this->getActivePlayerId();

    if ($this->debugMode()) {
      
      // $this->gainResource("idol_slot", $playerId, -1);
      // $this->gainResource("idol", $playerId, -1);
      // $this->gainResource("idol_slot", $playerId, 1);
      // $this->gainResource("idol", $playerId, 1);
      // return;
      
      
      // $id = $this->sqlWrapper->getCardId("item", 1);
      // $id = $this->sqlWrapper->getCardId("item", 50);

      //debug
      $id = $this->sqlWrapper->getCardId("art", 54);
      $card = $this->sqlWrapper->getCardFromId($id);
      $this->sqlWrapper->moveCard($card, $playerId, 'hand', [["msg" => ""]]);
      return;

      // $notif = [["msg" => ""]];
      // $this->sqlWrapper->moveCards($playerId, 'play', 'deck', $notif);
      // $this->sqlWrapper->moveCards($playerId, 'deck', 'hand', $notif);
      // $this->sqlWrapper->moveCards($playerId, 'hand', 'play', $notif);
      // return;
    }

    $this->moveIdol($playerId, -1);
    $source = array("component" => "idol", "type" => $bonusName);
    $this->idolSlotEffect($bonusName, $playerId, $source);
  }

  function idolSlotEffect($bonusName, $playerId, $source) {
    switch($bonusName) {
      case "jewel":
        $this->gainResource("coins", $playerId, -1, $source);
        $this->gainResource("jewel", $playerId, 1, $source);
        break;
      case "arrowhead":
        $this->gainResource("arrowhead", $playerId, 1, $source);
        break;
      case "tablet":
        $this->gainResource("tablet", $playerId, 2, $source);
        break;
      case "coins":
        $this->gainResource("coins", $playerId, 1, $source);
        $this->gainResource("compass", $playerId, 1, $source);
        break;
      case "card":
        $this->gainResource("card", $playerId, 1);
        break;
      default:
        throw new BgaUserException("Unknown bonus $bonusName");
    }
    $this->incStat(1, "idol-bonus", $playerId);
    $this->incStat(1, "idol-".$bonusName, $playerId);
  }

  function freeWorkerAmt($player) {
    $sites = $this->sqlWrapper->getAllSites();
    $meeples = 0;
    foreach ($sites as $site) {
      foreach ($site["slots"] as $slot) {
        if ($slot === $player) {
          $meeples++;
        }
      }
    }
    return 2 - $meeples;
  }

  function sortRemoveDuplicateTravel($conversions) {
    $cmpFn = function($a, $b) {
      foreach(["needed", "remaining"] as $key) {
        foreach([BOOT, SHIP, CAR, PLANE] as $token) {
          $cmp = $a[$key][$token] <=> $b[$key][$token];
          if ($cmp != 0) {
            return $cmp;
          }
        }
      }
      return 0;
    };

    usort($conversions, $cmpFn);

    $noDuplicateConversions = [$conversions[0]];
    for ($i = 1; $i < count($conversions); $i++) {
      if($cmpFn($conversions[$i], $conversions[$i-1]) != 0) {
        array_push($noDuplicateConversions, $conversions[$i]);
      }
    }
    return $noDuplicateConversions;
  }

  function possibleConversions(&$needed, &$available, $ocarina, $min = BOOT) {
    $numNeeded = 0;
    $numAvailable = 0;
    foreach([BOOT, SHIP, CAR, PLANE] as $token) {
      $numNeeded += $needed[$token];
      $numAvailable += $available[$token];
    }

    $options = [["needed" => $needed, "remaining" => $available]];
    if ($numNeeded > 0 && $numAvailable > 0) {
      foreach($needed as $tokenNeeded => $amtNeeded) {
        if($tokenNeeded < $min) {
          continue;
        }
        if ($amtNeeded > 0) {
          foreach($available as $tokenAvailable => $amtAvailable) {
            if ($amtAvailable > 0 && ($tokenNeeded == BOOT || $tokenNeeded == $tokenAvailable || $tokenAvailable == PLANE || $ocarina)) {
              $newNeeded = $needed;
              $newAvailable = $available;
              $newNeeded[$tokenNeeded]--;
              $newAvailable[$tokenAvailable]--;

              $deepOptions = $this->possibleConversions($newNeeded, $newAvailable, $ocarina, $tokenNeeded);
              foreach ($deepOptions as $option) {
                array_push($options, $option);
              }
            }
          }
        }
      }
    }
    return $this->sortRemoveDuplicateTravel($options);
  }

  function usefulTravels($requierements, $tokens, $discount, $ocarina) {
    $fullTravelArray = function($tokens) {
      $fullArray = [BOOT => 0, SHIP => 0, CAR => 0, PLANE =>0];
      foreach ($tokens as $token) {
        $fullArray[$token]++;
      }
      return $fullArray;
    };

    $iconsTravelArray = function($tokens) {
      $icons = [];
      foreach ($tokens as $token => $amt) {
        for ($i = 0; $i < $amt; $i++) {
          array_push($icons,$token);
        }
      }
      return $icons;
    };

    $diffTravelArray = function (&$a, &$b) {
      $r = [];
      foreach([PLANE, SHIP, CAR, BOOT] as $token) {
        $r[$token] = $a[$token] - $b[$token];
      }
      return $r;
    };

    $countIcons = function(&$travel) {
      $c = 0;
      foreach($travel as $token => $amt) {
        $c += $amt;
      }
      return $c;
    };

    $needed = $fullTravelArray($requierements);
    $availableDiscount = $fullTravelArray($discount);
    $available = $fullTravelArray($tokens);

    $selectBest = function($conversions) use ($countIcons, &$needed) {
      $minNeeded = $countIcons($needed);
      foreach($conversions as $disc) {
        $minNeeded = min($countIcons($disc["needed"]), $minNeeded);
      }

      $bests = [];
      foreach($conversions as $conv) {
        if ($countIcons($conv["needed"]) == $minNeeded) {
          array_push($bests, $conv);
        }
      }
      return $bests;
    };

    $discountConversions = $selectBest($this->possibleConversions($needed, $availableDiscount, $ocarina));
    foreach($discountConversions as $i => $disc) {
      $discountConversions[$i]["remaining"] = [];
    }

    $travelConversions = [];
    foreach($discountConversions as $discountConvert) {
      $travelConversions = array_merge($travelConversions, $this->possibleConversions($discountConvert["needed"], $available, $ocarina));
    }
    $travelConversions = $selectBest($this->sortRemoveDuplicateTravel($travelConversions));

    $unpaid = $countIcons($travelConversions[0]["needed"]);
    $options = [];

    foreach($travelConversions as $conversion) {
      array_push($options, [
        "remaining" => $iconsTravelArray($conversion["remaining"]),
        "used" => $iconsTravelArray($diffTravelArray($available, $conversion["remaining"])),
        "needed" => $iconsTravelArray($conversion["needed"])
      ]);
    }

    $res = [
      "missing" => $unpaid,
      "options" => $options
    ];
    return $res;
  }

  function automaticTravelPayment($travelResources, $options) {
    $travelIconsAutoSpendable = [BOOT => 0, SHIP => 0, CAR => 0, PLANE => 0];

    foreach ([BOOT, SHIP, CAR, PLANE] as $resourcesToken) {
      $travelIconsAutoSpendable[$resourcesToken] = $travelResources[$resourcesToken];
    }
    foreach($options as $option) {
      $travelIconsOption = [BOOT => 0, SHIP => 0, CAR => 0, PLANE => 0];
      foreach($option["needed"] as $neededTravel) {
        $travelIconsOption[$neededTravel]++;
      }
      foreach($travelIconsOption as $icon => $amt) {
        $travelIconsAutoSpendable[$icon] = min($travelIconsAutoSpendable[$icon], $amt);
      }
    }

    $autoSpendableIcons = [];
    foreach($travelIconsAutoSpendable as $icon => $amt) {
      for ($i = 0; $i < $amt; $i++) {
        array_push($autoSpendableIcons, $icon);
      }
    }
    return $autoSpendableIcons;
  }

  function alreadyPaid($pay, $payments) {
    foreach ($payments as $payment) {
      if($pay["type"] == $payment["pay"]["type"]) {
        switch ($pay["type"]) {
          case "card":
            if ($pay["id"] == $payment["pay"]["id"]) {
              return true;
            }
            break;
          case "assistant":
          case "guardian":
            if ($pay["num"] == $payment["pay"]["num"]) {
              return true;
            }
            break;
        }
      }
    }
    return false;
  }

  function validPayment($playerId, $pay, &$resources, $goldenwing) {
    $payment = NULL;
    switch($pay["type"]) {
      case "card":
        $id = $pay["id"];
        $cardTravel = $this->sqlWrapper->getCardFromId($id, $playerId);
        if ($cardTravel && $cardTravel['position'] == 'hand') {
          $cardInfo = $cardTravel["info"];
          $payment = ["payment" => $this->gameData->cardTravel($cardInfo), "object" => $cardTravel];
        }
        break;
      case "buyplane":
        $goldenwingCost = $goldenwing ? 1 : 2;
        if ($resources["coins"] < $goldenwingCost) {
          throw new BgaUserException(clienttranslate("Not enough ").$this->resText("coins"));
        }

        $payment = ["payment" => [PLANE], "object" =>  NULL];
        $resources["coins"] -= $goldenwingCost;
        break;
      case "assistant":
        $assNum = $pay["num"];
        $assistant = $this->sqlWrapper->getAssistantFromNum($assNum);
        if ($assistant["ready"] == 1 && $assistant["in_hand"] == $playerId) {
          $effect = $this->gameData->assistantPower($assNum, $assistant["gold"]);
          if (!$effect["travel"]) {
            throw new BgaUserException("Cannot pay with that assistant");
          }
          $payment = ["payment" => $effect["travel"], "object" => $assNum];
        }
        break;
      case "guardian":
        $num = $pay["num"];
        $boons = $this->sqlWrapper->getBoons($playerId, true);
        if (!in_array($num, $boons)) {
          throw new BgaUserException(clienttranslate("That is not your guardian boon"));
        }
        $boon = $this->gameData->guardianBoon($num);
        if(!isset($boon["travel"])) {
          throw new BgaUserException(clienttranslate("Cannot pay travel with guardian $num"));
        }
        $payment = ["payment" => $boon["travel"], "object" => $num];
        break;
      case "playedTokens":
        $travelType = $this->tokenTravelTranslate($pay["token"]);
        if ($resources[$travelType] < 1) {
          throw new BgaUserException(clienttranslate("Not enough ").$this->resText($travelType));
        }
        $payment = ["payment" => [$travelType], "object" => $travelType];
        $resources[$travelType] -=1;
        break;
      case "autoTokens":
        $payment = ["payment" => $pay["tokens"], "object" => $pay["tokens"]];
        foreach ($pay["tokens"] as $token) {
          $resources[$token] -=1;
        }
        break;
    }
    return $payment;
  }

  function spendPayment ($playerId, $pay, $goldenwing) {
    switch($pay["pay"]["type"]) {
      case "card":
        $notif = [["msg" => clienttranslate('${playerName} discards ${cardName} for travel symbols')]];
        $this->sqlWrapper->moveCard($pay["object"], $playerId, 'play', $notif);
        break;
      case "buyplane":
        $this->gainResource("coins", $playerId, -($goldenwing ? 1 : 2));
        break;
        $text = $goldenwing ?
          clienttranslate('${player_name} buys a plane symbol for 2 coins') :
          clienttranslate('${player_name} buys a plane symbol for 1 coin (The Golden Wing)');
        $this->notifyAllPlayers("buyPlane", $text,
        array(
          "player_name" => $this->getActivePlayerName(),
          "player_id" => $this->getActivePlayerId()
        ));
      case "assistant":
        $this->sqlWrapper->changeAssistantUsed($pay["object"], true, clienttranslate('${player_name} uses his assistant for travel icons'));
        break;
      case "guardian":
        $this->sqlWrapper->setGuardianBoonUsed($pay["object"], true, ["msg" => clienttranslate('${player_name} uses his guardian for travel symbol')]);
        break;
      case "playedTokens":
        $this->gainResource($pay["object"], $playerId, -1);
        break;
      case "autoTokens":
        foreach ($pay["object"] as $token) {
          $this->gainResource($token, $playerId, -1);
        }
        break;
    }
  }

  function payTravel($iconReqs, $payment, $discount) {
    $playerId = $this->getActivePlayerId();
    $ocarina = $this->effectActive($playerId, Effect::Guardians_Ocarina);
    $goldenwing = $this->effectActive($playerId, Effect::The_Golden_Wing);

    $currentPlayerResources = $this->sqlWrapper->getPlayerResources($playerId);
    $currentChoices = $this->usefulTravels($iconReqs, [], $discount, $ocarina);
    $currentDiscount = ($currentChoices["missing"] < count($iconReqs)) ? $discount : [];

    $travelAuto = $this->automaticTravelPayment($currentPlayerResources, $currentChoices["options"]);
    if (count($travelAuto) > 0) {
      array_unshift($payment, ["type" => "autoTokens", "tokens" => $travelAuto]);
    }

    $currentPaymentUsed = [];
    $validPayments = [];
    $remainingChoice = null;
    if (!is_null($payment)) {
      foreach($payment as $i => $pay) {
        if ($pay["type"] == "choice") {
          $remainingChoice = $pay["num"];
          continue;
        }

        if ($this->alreadyPaid($pay, $validPayments)) {
          continue;
        }

        $resources = $currentPlayerResources;
        $res = $this->validPayment($playerId, $pay, $resources, $goldenwing);
        if (!is_null($res)) {
          $paymentUsed = array_merge($currentPaymentUsed, $res["payment"]);
          $choices = $this->usefulTravels($iconReqs, $paymentUsed, $currentDiscount, $ocarina);

          if ($choices["missing"] < $currentChoices["missing"]) {
            $currentChoices = $choices;
            $currentPlayerResources = $resources;
            $currentPaymentUsed = $paymentUsed;
            array_push($validPayments, ["pay" => $pay, "object" => $res["object"]]);
          }
        }
      }
    }

    if ($currentChoices["missing"] > 0 || (count($currentChoices["options"]) > 1 && is_null($remainingChoice))) {
      $resources = [];
      foreach ([BOOT, SHIP, CAR, PLANE] as $res) {
        $resources[$this->travelTokenTranslate($res)] = $currentPlayerResources[$res];
      }
      $resources["coins"] = $currentPlayerResources["coins"];

      $options = [];
      if ($currentChoices["missing"] == 0) {
        foreach($currentChoices["options"] as $option) {
          array_push($options, $this->travelArrayTranslate($option["used"]));
        }
      }

      $travelInfos = [
        "requiered" => $this->travelArrayTranslate($iconReqs),
        "discount" => $this->travelArrayTranslate($currentDiscount),
        "current" => $this->travelArrayTranslate($currentPaymentUsed),
        "resources" => $resources,
        "options" => $options
      ];
      throw new BgaUserException(JSON_ENCODE(["travel" => $travelInfos]));
    }

    if ($ocarina) {
      $this->notifyAllPlayers("freePlanes", clienttranslate("All travel symbols count as planes (Guardian's Ocarina)"), array());
    }

    foreach ($validPayments as $pay) {
      $this->spendPayment($playerId, $pay, $goldenwing);
    }

    $choice = (count($currentChoices["options"]) == 1) ? 0 : $remainingChoice;
    foreach ($currentChoices["options"][$choice]["remaining"] as $token) {
      $this->gainResource($token, $playerId, 1);
    }
  }

  function effectActive($playerId, $effect) {
    $effects = $this->sqlWrapper->getPlayerEffects($playerId);
    return in_array($effect, $effects);
  }

  function availableGuardians($targetLocation = -1, $notOccupiedbyAnyOtherPlayer = false)
  {
    $playerId = $this->getActivePlayerId();
    $available_guards = [];
    $sites = [];
    if ($targetLocation == -1) {
      $sites = $this->sqlWrapper->getAllSites();
    }
    else {
      $sites[0] = $this->sqlWrapper->getSite($targetLocation);
    }

    foreach ($sites as $site) {
      if ($site["threat"]) {
        if ($notOccupiedbyAnyOtherPlayer) {
          if ($this->isUnoccupiedByAnyOtherPlayer($site, $playerId)) {
            array_push($available_guards, $site["guardian_num"]);
          }
        }
        else {
          if ($this->isOccupied($site, $playerId)) {
            array_push($available_guards, $site["guardian_num"]);
          }
        }
      }
    }
    return $available_guards;
  }
  function freeOvercome($locationId = -1) {
    $playerId = $this->getActivePlayerId();
    $guards = $this->availableGuardians($locationId);
    switch (count($guards)) {
      case 0: throw new BgaUserException(clienttranslate("Select a valid guardian")); break;
      case 1: $this->overcomeGuard($guards[0], "", true); break;
      default: throw new BgaUserException(clienttranslate("Incorrect number of guards found"));
    }
  }
  function overcomeGuard($guardNum, $movePayment, $free = false) {
    $cost = $this->gameData->guardianCost($guardNum);
    $playerId = $this->getActivePlayerId();
    if (!$free) {
      foreach ($cost as $type => $amt) {
        if ($type == "travel") {
          $this->payTravel($amt, $movePayment, []);
        }
        else if ($type == "discard") {
          if (array_key_exists(0, $movePayment)) {
            if ($movePayment[0]["type"] !== "card") {
              throw new BgaUserException("Trying to discard something else than a card");
            }
            $this->discardCard($movePayment[0]["id"]);
          }
          else {
            throw new BgaUserException(JSON_ENCODE(["discard" => 1]));
          }
        }
        else {
          $this->gainResource($type, $playerId, -$amt, array("component" => "guardian", "num" => $guardNum));
        }
      }
    }
    $this->sqlWrapper->setGuardianToPlayer($guardNum, $playerId, ["msg" => clienttranslate('${player_name} overcame the guardian')]);
    if ($this->effectActive($playerId, Effect::Plaster_Casting)) {
      $this->gainResource("tablet", $playerId, 1, array("component" => "guardian", "num" => $guardNum));
    }
    $this->incStat(1, "guardians", $playerId);
    $this->incStat(1, "guardians-".$this->getGameStateValue("round"), $playerId);
  }

  function filterFearCards($cards) {
    $onlyfears = [];
    foreach ($cards as $card) {
      if ($card["info"]->type() == "basic" && $card["info"]->value == "fear") {
        array_push($onlyfears, $card);
      }
    }
    return $onlyfears;
  }

  function getFirstSlotIdx($site, $player) {
    foreach ($site["slots"] as $idx => $occupied) {
      if ($player === $occupied) {
        return $idx;
      }
    }
    return NULL;
  }

  function isOccupied($site, $player) {
    return !is_null($this->getFirstSlotIdx($site, $player));
  }

  function isUnoccupied($site) {
    foreach ($site["slots"] as $slot) {
      if (!is_null($slot)) {
        return false;
      }
    }
    return true;
  }

  function isUnoccupiedByAnyOtherPlayer($site, $player) {
    foreach ($site["slots"] as $slot) {
      if (!is_null($slot) && $slot != $player) {
        return false;
      }
    }
    return true;
  }

  function checkSiteSize($site, $possibilities) {
    if (!$site["discovered"]) {
      return false;
    }
    foreach ($possibilities as $possibility) {
      if ($possibility == $site["size"]) {
        return true;
      }
    }
    return false;
  }

  function siteRow ($id) {
    $siteToRow = [0, 0, 0, 0, 0, 1, 1, 1, 1, 2, 2, 2, 2, 3, 3, 3, 3];
    return $siteToRow[$id];
  }

  function rowSites ($row) {
    $rowToSites = [range(0, 4), range(5, 8), range(9, 12), range(13, 16)];
    return $rowToSites[$row];
  }


  function moveToSite($siteId, $movePayment, $relocateFrom = null) {
    $playerId = $this->getActivePlayerId();
    $guards = array();
    if ($siteId !== "home") {
      $guards = $this->availableGuardians($siteId);
    }
    if (is_null($relocateFrom)) {
      if ($this->gamestate->getCurrentMainState()->name == "researchBonus" && $this->currentSpecialResearch() == "guard" ) {
        if( $this->getActivePlayerId() != $this->getCurrentPlayerId())
          throw new BgaUserException(clienttranslate("It is not your turn"));
        if (count($guards) == 0) {
          throw new BgaUserException(clienttranslate("Select a valid guardian"));
        }
        $this->overcomeGuard($guards[0], $movePayment, true);
        $this->setGameStateValue("special-research-done", 1);
        $this->didResearch();
        return;
      }


      $moveString = base64_decode($movePayment);
      $movePayment = json_decode($moveString, true);

      $this->checkAction("digSite");
    }

    $targetSlotNo = NULL;
    $site = NULL;
    if ($siteId != "home") {
      if (count($guards) > 0 ) {
        $this->overcomeGuard($guards[0], $movePayment);
        $this->gamestate->nextState("main_action_done");
        return;
      }

      $site = $this->sqlWrapper->getSite($siteId);
      $targetSlotNo = $this->getFirstSlotIdx($site, NULL);

      if (is_null($targetSlotNo)) {
        throw new BgaUserException(clienttranslate("There is no free spot on that site"));
      }

      if ($this->freeWorkerAmt($playerId) <= 0 && is_null($relocateFrom)) {
        throw new BgaUserException(clienttranslate("You have no free archaeologist"));
      }
    }

    $artActive = $this->getGameStateValue("art-active");
    if ($artActive >= 0 && Artifact::from($artActive) == Artifact::Passage_Shell && $siteId > 4) {
      throw new BgaUserException(clienttranslate("You must travel to a basecamp site"));
    }

    if (is_null($relocateFrom)) {
      $discount = [];
      foreach ([BOOT, SHIP, CAR, PLANE] as $token) {
        $amt = $this->getGameStateValue("discount-".$this->travelTokenTranslate($token));
        for ($i = 0; $i < $amt; $i++) {
          array_push($discount, $token);
        }
      }
      $this->payTravel($this->gameData->siteTravelCost($siteId, $targetSlotNo), $movePayment, $discount);
    }

    $fromSlot = NULL;
    if (!is_null($relocateFrom)) {
      $siteFrom = $this->sqlWrapper->getSite($relocateFrom);
      $fromSlot = $this->getFirstSlotIdx($siteFrom, $playerId);
      if (is_null($fromSlot)) {
        throw new BgaUserException(clienttranslate("You don't have an archaeologist at the location you are trying to move from"));
      }
    }
    $targetSite = ($siteId == "home") ? NULL : $siteId;
    $msg = ($siteId == "home") ? clienttranslate('${player_name} moves his archaeologist back to the basecamp') : clienttranslate('${player_name} moves his archaeologist to a site');
    $this->sqlWrapper->moveSlotWorker($playerId, $relocateFrom, $fromSlot, $targetSite, $targetSlotNo, ["msg" => $msg]);

    if ($siteId == "home") {
      return;
    }
    else if ($site["discovered"]) {
      $this->siteEffect($site["size"], $site["location_num"]);
    }
    else {
      $row = $this->siteRow($siteId);
      if ($row == 0) {
        throw new BgaUserException("Weird, you are trying to discover base tile");
      }
      if ($row < 3) {
        $compassAmt = -3;
      }
      else {
        $compassAmt = -6;
      }
      $this->gainResource("compass", $playerId, $compassAmt, array("component" => "sitebox", "id" => $siteId));
      if ($compassAmt == -6) {
        $this->gainResource("idol", $playerId, 1);
      }

      $this->notifyAllPlayers("idolEffect", clienttranslate('${player_name} evaluates the effect of the idol'),
        array(
        "player_name" => $this->getCurrentPlayerName(),
        "playerId" => $this->getCurrentPlayerId()
      ));
      $this->setGameStateValue("site-buffer", $siteId);
      $this->gamestate->nextState("discover");
      $idolEffect = $site["idol_bonus"];
      switch ($idolEffect) {
        case "exile":
          $this->gamestate->nextState("idolExile");
          break;
        case "upgrade":
          $this->gamestate->nextState("idolUpgrade");

          break;
        case "refresh":
          if (count($this->sqlWrapper->getPlayerAssistants($playerId)) > 0) {
            $this->gamestate->nextState("idolRefresh");
          }
          else {
            $this->notifyAllPlayers("noRefresh", clienttranslate("No assistants to refresh"), array());
            $this->revealLocation();
          }
          //TODO
          break;
        default:
          $this->gainResource($idolEffect, $playerId, 1, array("component" => "sitebox", "id" => $siteId));
          $this->revealLocation();
      }
      $this->notifyAllPlayers("idolGain", '',
        array(
        "player_name" => $this->getCurrentPlayerName(),
        "playerId" => $this->getCurrentPlayerId(),
        "position" => $siteId
      ));

    }
  }
  function cancelTravel() {
    $this->gamestate->nextState("cancel");
    $this->notifyAllPlayers(
      "cancelTravel",
      clienttranslate('${player_name} chooses not to travel'),
      array(
        "player_name" => $this->getActivePlayerName()
      )
    );
  }
  function revealLocation() {
    $siteId = $this->getGameStateValue("site-buffer");
    $row = $this->siteRow($siteId);
    if ($row == 0) {
      throw new BgaUserException("Weird, you are trying to discover base tile");
    }

    if ($row < 3) {
      $size = 'small';
    }
    else {
      $size = 'big';
    }
    $amt = 1;
    /*if ($size == "big") {
      $amt = 2;
    }*/
    $playerId = $this->getActivePlayerId();
    $this->gainResource("idol", $playerId, $amt);
    $newSite = $this->sqlWrapper->getTopSiteDeck($size == "small");
    $notif = ["msg" => clienttranslate('${player_name} discovers a new location')];
    $this->sqlWrapper->setSitePosition($newSite["location_id"], $siteId, $size, $newSite["location_num"], $notif);
    $this->incStat(1, "sites-discovered", $playerId);
    $this->incStat(1, "sites-discovered-".$size, $playerId);
    $this->undoSavePoint();
    $this->setGameStateValue("site-buffer", -1);
    $this->setGameStateValue("guard-buffer", $siteId);
    $this->siteEffect($size, $newSite["location_num"]);
  }

  function placeGuard($siteId) {
    $guard = $this->sqlWrapper->getTopGuardianDeck();
    $this->sqlWrapper->setGuardianPosition($guard, $siteId, ["msg" => clienttranslate('A wild guardian appears')]);
    $this->undoSavePoint();
    $this->setGameStateValue("guard-buffer", -1);
  }

  function siteEffect($size, $num, $free = false) {
    if (!$free) {
      $this->gamestate->nextState("siteEffect");
    }
    $playerId = $this->getActivePlayerId();
    $gains = $this->gameData->siteEffects($size, $num);
    $artActive = $this->getGameStateValue("art-active");
    $double = $size == "basic" && $artActive >= 0 && Artifact::from($artActive) == Artifact::Passage_Shell;
    $iters = 1;
    if ($double) {
      $iters = 2;
    }
    $mustDiscard = false;
    $buyFreeItem = false;
    $idolSlotRemaining = false;
    foreach($gains as $type => $amt) {
      if ($type == "discardforjewel") {
        $mustDiscard = true;
        for ($i = 0; $i < $iters; $i++) {
          $this->gainResource("jewel", $playerId, 1, array("component" => "site", "size" => $size, "num" => $num));
        }
      }
      else if ($type == "buyfreeitem") {
        $buyFreeItem = true;
      }
      else if($type == "idolback") {
        $idolSlots = $this->sqlWrapper->getPlayerResources($playerId)["idol_slot"];
        if ($idolSlots < 4) {
          $this->moveIdol($playerId, 1);
        }
        else {
          $idolSlotRemaining = true;
        }
      }
      else {
        for ($i = 0; $i < $iters; $i++) {
          $this->gainResource($type, $playerId, $amt, array("component" => "site", "size" => $size, "num" => $num));
        }
      }
    }
    $this->incStat($double ? 2 : 1, "sites-activated", $playerId);
    $this->incStat($double ? 2 : 1, "sites-activated-".$size, $playerId);
    if ($buyFreeItem) {
      $this->setGameStateValue("discount-coins", 9999);
      $this->setGameStateValue("free-item-site-id", $num);
      $this->gamestate->nextState("plane");
    }
    else if ($mustDiscard) {  // is discard jewel
      if ($double) {
        $this->gamestate->nextState("jewelDiscardShell");
      }
      else {
        $this->gamestate->nextState("jewelDiscard");
      }
    }
    else if ($idolSlotRemaining) {
      $this->gamestate->nextState("waitIdolSlot");
    }
    else {
      $this->setGameStateValue("art-active", -1);
      $siteId = $this->getGameStateValue("guard-buffer");
      if ($siteId > -1) {
        $this->placeGuard($siteId);
      }
      if (!$free) {
        $this->gamestate->nextState("evalDone");
      }
    }
  }

  function planeCompass() {
    $this->checkAction("planeCompass");
    $gains = $this->freeItemFallback();
    foreach ($gains as $resource => $amt) {
      $this->gainResource($resource, $this->getActivePlayerId(), $amt);
    }
    $this->gamestate->nextState("main_action_done");
    $siteId = $this->getGameStateValue("guard-buffer");
    if ($siteId > -1) {
      $this->placeGuard($siteId);
    }
  }

  function uncoverIdol($option) {
    $this->checkAction("uncoverIdol");
    $playerId = $this->getActivePlayerId();
    if ($option == 1) {
      $this->gainResource("idol_slot", $playerId, 1);
      $this->gainResource("idol", $playerId, 1);
    }
    else if ($option != 0) {
      throw new BgaUserException("invalid uncoverIdol option");
    }
    $siteId = $this->getGameStateValue("guard-buffer");
    if ($siteId > -1) {
      $this->placeGuard($siteId);
    }
    $this->gamestate->nextState("main_action_done");
  }

  function idolExile($cardId) {
    $this->checkAction("exile");
    $this->exile($cardId);
    //$this->gamestate->nextState("exileDone");
  }
  function clientExile($cardId) {
    $this->checkAction("exile");
    $name = $this->gamestate->getCurrentMainState()->name;
    if ($name == "idolExile" || $name == "mayExile") {
      $this->exile($cardId);
      return;
    }
    if ($name == "researchBonus") {
      if ($this->currentSpecialResearch() == "exile" && $this->getGameStateValue("special-research-done") != 1) {
        $this->exile($cardId);

        $this->setGameStateValue("special-research-done", 1);
        $this->didResearch();
        return;
      }
      else if($this->getGameStateValue("research-statue-done") != 1) {
        $this->exile($cardId);

        $this->setGameStateValue("research-statue-done", 1);
        $this->didResearch();
        return;
      }
    }
    throw new BgaUserException("Trying to exile a card which is not possible right now");
  }
  function didResearch() {
    if ($this->researchDone()) {
      $this->gamestate->nextState("research_done");
    }
    else {
      $this->gamestate->nextState("researchRemains");
    }
  }
  function exile($cardId, $fromSupply = false) {
    if ($cardId == "cancel") {
      $this->notifyAllPlayers('exileCancel', clienttranslate('${player_name} chooses not to exile anything'),
      array("player_name" => self::getActivePlayerName())
      );
      /*if ($this->gamestate->getCurrentMainState()->name == "researchBonus") {
        $this->setGameStateValue("special-research-done", 1);
        $this->didResearch();
      }*/
    }
    else {
      $card = $this->sqlWrapper->getCardFromId($cardId);
      if ($fromSupply) {
        if ($card['position'] != 'supply') {
          throw new BgaUserException("Invalid attempt to exile card");
        }
      }
      else {
        $playerId = $this->getActivePlayerId();
        if ($card['playerId'] != $playerId || ($card['position'] != 'hand' && $card['position'] != 'play')) {
          throw new BgaUserException(clienttranslate("You cannot exile that card"));
        }
      }

      $notif = [["msg" => clienttranslate('${playerName} exiles ${cardName}')]];
      $this->sqlWrapper->moveCard($card, null, 'discard', $notif);
      $this->incStat(1, "exiled", $this->getActivePlayerId());
      $cardSpecial = $this->gameData->cardSpecial($card["info"]);
      if (!is_null($cardSpecial) && isset($cardSpecial["exiling"])) {
        foreach ($cardSpecial["exiling"] as $res => $amt) {
          $this->gainResource($res, $this->getActivePlayerId(), $amt);
        }
      }
    }

    switch($this->gamestate->getCurrentMainState()->name) {
      case "idolExile":
        $this->revealLocation();
        break;
      case "mayExile":
        if ($this->researchDone()) {
          $this->gamestate->nextState("exileDone");
        }
        else {
          //$this->gamestate->nextState("exileDone");
          $this->gamestate->nextState("researchRemains");
        }
    }
  }

  function useGuard($guardNum, $arg = "") {
    $this->checkAction("useGuardPower");
    $arg = base64_decode($arg);
    $playerId = $this->getCurrentPlayerId();
    $boons = $this->sqlWrapper->getBoons($playerId, true);
    if (!in_array($guardNum, $boons)) {
      $usedBoons = $this->sqlWrapper->getBoons($playerId, false);
      if (in_array($guardNum, $usedBoons)) {
        throw new BgaUserException(clienttranslate("You have already used that boon"));
      }
      else {
        throw new BgaUserException(clienttranslate("That is not your guardian boon"));
      }
    }
    $this->sqlWrapper->setGuardianBoonUsed($guardNum, true, ["msg" => clienttranslate('${player_name} uses his guardian boon')]);

    $boon = $this->gameData->guardianBoon($guardNum);
    if (isset($boon["card"])) {
      $this->gainResource("card", $playerId, 1);
    }
    else if (isset($boon["exile"])) {
      $this->exile($arg);
    }
    else if (isset($boon["upgrade"])) {
      $this->upgrade($arg, true);
    }
    else {
      throw new BgaUserException("Cannot use guard $guardNum");
    }
  }

  function consumeGuard($guardNum, $playerId) {
    if (!in_array($guardNum, $this->sqlWrapper->getBoons($playerId, true))) {
      throw new BgaUserException(clienttranslate("That is not your guardian boon"));
    }
    $this->sqlWrapper->setGuardianBoonUsed($guardNum, true, ["msg" => clienttranslate('${player_name} discards his guardian boon')]);
  }

  function gainGuardBack($guardNum, $playerId) {
    if (!in_array($guardNum, $this->sqlWrapper->getBoons($playerId, false))) {
      throw new BgaUserException(clienttranslate("That is not your guardian boon"));
    }
    $this->sqlWrapper->setGuardianBoonUsed($guardNum, false, ["msg" => clienttranslate('${player_name} get his guardian boon back')]);
  }

  function useAssistant($assNum, $assArg, $payment) {
    $assistant = $this->sqlWrapper->getAssistantFromNum($assNum);
    $playerId = $this->getActivePlayerId();
    if ($this->getCurrentPlayerId() != $playerId) {
      throw new BgaUserException("It is not your turn");
    }
    if (is_null($assistant["in_hand"]) &&
    ($this->currentSpecialResearch() == "assistant-silver" || $this->currentSpecialResearch() == "assistant-special") && $this->getGameStateValue("special-research-done") == 0) {
      $this->getNewAssistant($assNum);
      return;
    }

    if ($this->gamestate->getCurrentMainState()->name == "artActivateAss") {
      if ($assistant["in_offer"] == 4) {
        throw new BgaUserException(clienttranslate("You cannot use artifacts with survivors from the first expedition (this is not a bug, this rule is confirmed with the game designers)"));
      }
      $goldPower = $this->getGameStateValue("art-active-assistant-gold") > 0;
      $playerAssistant = $this->getGameStateValue("art-active-assistant-players") > 0;
      $handAssistant = $assistant["in_hand"];
      if ((!$playerAssistant && is_null($handAssistant)) || ($playerAssistant && !is_null($handAssistant))) {
        $effect = $this->gameData->assistantPower($assNum, $goldPower);
        $this->assistantEffect($assNum, $assArg, $goldPower, $payment);
        if (!isset($effect["discount"]) && !isset($effect["discard"])) {
          $this->artDone();
        }
        return;
      }
    }

    if ($assistant["in_hand"] == $playerId) {
      if ($this->currentSpecialResearch() == "assistant-gold" && $this->getGameStateValue("special-research-done") == 0) {
        $this->upgradeAssistant($assNum);
        $this->refreshAssistant($assNum);
      }
      else if ($this->currentSpecialResearch() == "assistant-refresh") {
        $this->refreshAssistant($assNum);
        $this->setGameStateValue("special-research-done", 1);
        $this->didResearch();
      }
      else if ($this->gamestate->getCurrentMainState()->name == "idolRefresh") {
        $this->refreshAssistant($assNum);
        $this->revealLocation();
      }
      else if ($assistant["ready"] == 1) {
        $effect = $this->gameData->assistantPower($assNum, $assistant["gold"]);
        if (isset($effect["discount"])) {
          $this->checkAction("useActionAssistant");
        }
        $this->assistantEffect($assNum, $assArg, $assistant["gold"], $payment);
        return;
      }

      else {
        throw new BgaUserException(clienttranslate("Cannot do anything with that assistant right now"));
      }
      return;
    }
    throw new BgaUserException(clienttranslate("Nothing to do with that assistant right now"));
  }
  function getNewAssistant($assNum) {
    $playerId = $this->getActivePlayerId();
    $assistant = $this->sqlWrapper->getAssistantFromNum($assNum);
    if ($assistant["in_hand"]) {
      throw new BgaUserException(clienttranslate("Trying to get assistant not in a stack"));
    }
    $stackId = $assistant["in_offer"];
    $assistants = $this->sqlWrapper->getAssistantsStack($stackId);
    $numAssistants = count($assistants);
    if ($numAssistants == 0) {
      throw new BgaUserException(clienttranslate("No assistant available in this stack"));
    }
    $topAssistantNum = $assistants[0]["num"];
    if ($this->currentSpecialResearch() == "assistant-special") {
      if ($assistant["in_offer"] != 4) {
        throw new BgaUserException(clienttranslate("You must select an assistant from the current research space"));
      }
    }
    else {
      if ($topAssistantNum != $assNum) {
        throw new BgaUserException(clienttranslate("trying to get assistant that is not at the top of the deck"));
      }
      if ($assistant["in_offer"] == 4) {
        throw new BgaUserException(clienttranslate("You must select an assistant from one of the 3 stacks at the bottom right of the board"));
      }
    }
    $revealedAss = ($numAssistants > 1 && $topAssistantNum == $assNum)?$assistants[1]:NULL;
    $this->sqlWrapper->moveAssistantFromStack($assNum, $playerId, clienttranslate('${player_name} got an assistant'), $revealedAss, ($numAssistants - 1), $stackId);
    if ($numAssistants > 1) {
      $this->undoSavePoint();
    }

    $this->setGameStateValue("special-research-done", 1);
    $this->didResearch();
  }
  function assistantEffect($assNum, $assArg, $gold, $payment) {
    $playerId = $this->getActivePlayerId();
    $assistant = $this->sqlWrapper->getAssistantFromNum($assNum);
    if ($assistant["in_hand"] && $assistant["in_hand"] == $playerId) {
      $this->sqlWrapper->changeAssistantUsed($assNum, true, clienttranslate('${player_name} uses an assistant'));
    }

    $assArg = base64_decode($assArg);
    $this->incStat(1, "assistant-activated", $playerId);
    $this->incStat(1, "assistant-activated-".($gold ? "gold" : "silver"), $playerId);
    $resArg = array("component" => "assistant", "num" => $assNum);
    $effect = $this->gameData->assistantPower($assNum, $gold);
    $resources = [];
    if (isset($effect["resourcesChoice"])) {
      $choice = ($assArg == "jewel") ? 1 : 0;
      $resources = $effect["resourcesChoice"][$choice];
    }
    else if (isset($effect["resources"])) {
      $resources = $effect["resources"];
    }
    if (isset($effect["payboot"])) {
      $this->payTravel([BOOT], json_decode($assArg, true), []);
    }
    if (isset($effect["exile"])) {
      $this->exile($assArg);
    }
    if (isset($effect["discard"])) {
      $this->gamestate->nextState("assistantDiscard");
    }
    if (isset($effect["upgrade"])) {
      $this->upgrade($assArg, true);
    }
    if (isset($effect["discount"])) {
      $card = $this->sqlWrapper->getCardFromId($assArg);
      if ($card["info"]->type() == "art") {
        $this->setGameStateValue("discount-compass", $effect["discount"]);
      }
      else if ($card["info"]->type() == "item") {
        $this->setGameStateValue("discount-coins", $effect["discount"]);
      }

      $freeAction = ($this->gamestate->getCurrentMainState()->name == "artActivateAss") && $card["info"]->type() == "art";
      $this->buyCard($assArg, $payment, false, !$freeAction, ["type" => "assistant", "id" => $assNum]);
      // not main action if on board
    }

    foreach ($resources as $resource => $amt) {
      $this->gainResource($resource, $playerId, $amt, $resArg);
    }
  }
  function upgradeAssistant($assNum) {
    $playerId = $this->getActivePlayerId();
    $assistant = $this->sqlWrapper->getAssistantFromNum($assNum);
    if (is_null($assistant["in_hand"]) || $assistant["in_hand"] != $playerId || $assistant["gold"] == 1) {
      throw new BgaUserException(clienttranslate("Cannot upgrade this assistant"));
    }
    $this->sqlWrapper->changeAssistantUpgarded($assNum, true, clienttranslate('${player_name} upgrades his assistant to gold'));
    $this->setGameStateValue("special-research-done", 1);
    $this->didResearch();
  }
  function refreshAssistant($assNum) {
    $this->sqlWrapper->changeAssistantUsed($assNum, false, clienttranslate('${player_name} refreshes his assistant'));
  }
  function clickResearch($researchId) {
    $this->checkAction("research");
    $this->research($researchId);
  }
  function research($researchId, $free = false, $forceType = null, $statueEffect = false) {
    $playerId = $this->getActivePlayerId();
    $playerResearch = $this->sqlWrapper->getPlayerResearch($playerId);
    $glassOptions = $this->gameData->researchPossibilities($playerResearch["research_glass"]);
    $bookOptions = $this->gameData->researchPossibilities($playerResearch["research_book"]);

    if (in_array($researchId, $glassOptions)) {
      $researchType = "glass";
    }
    else if (in_array($researchId, $bookOptions)) {
      if ($this->gameData->researchStep($researchId) > $this->gameData->researchStep($playerResearch["research_glass"])) {
        throw new BgaUserException(clienttranslate("Book can never be higher than glass"));
      }
      $researchType = "book";
      if ($researchId == 14) {
        throw new BgaUserException(clienttranslate("Book cannot go to the highest research spot"));
      }
    }
    else {
      throw new BgaUserException(clienttranslate("None of your tokens can go to that research space"));
    }
    $this->setGameStateValue("research-curr-type", $researchType == "book" ? 1 : 0);
    if (!is_null($forceType) && $forceType != $researchType) {
      throw new BgaUserException(clienttranslate("You must research with your $forceType"));
    }
    $toPay = $this->gameData->researchCost($researchId);
    $resArg = array("component" => "research", "id" => $researchId);
    if (!$free) {
      foreach($toPay as $resName => $amt) {
        $this->gainResource($resName, $playerId, -$amt, $resArg);
      }
    }

    $researchDone = true;

    $step = $this->gameData->researchStep($researchId);
    $rank = null;
    $stepBonus = "";
    $researchBonus = $this->sqlWrapper->getResearchBonus($researchId);
    if ($step == 8) {
      $this->undoSavePoint();
      $rank = 1;
      foreach ($this->loadPlayersBasicInfos() as $playId => $player) {
        $research = $this->sqlWrapper->getPlayerResearch($playId);
        if ($research["research_glass"] == 14) {
          $rank += 1;
        }
      }
    }
    else {
      $stepBonus = $this->gameData->researchBonus($step, $researchType === "book");
    }
    $notif = ["msg" => clienttranslate('${player_name} researches with his ${type}')];
    $this->sqlWrapper->setPlayerResearch($playerId, $researchType, $researchId, $rank, $notif);

    $feathers = $this->sqlWrapper->getFeathers($playerId);
    if ($feathers > 0 && $researchType == "book") {
      $notif = ["msg" => clienttranslate('${player_name} removes arrowheads from his book')];
      $this->sqlWrapper->setFeathers($playerId, 0, $notif);
      $this->gainResource("arrowhead", $playerId, $feathers, array("component" => "research", "id" => $researchId));
    }

    $this->setGameStateValue("special-research-done", 1);
    switch($stepBonus) {
      case "3compass":
        $this->gainResource("compass", $playerId, 3, $resArg);
        break;
      case "2coins":
        $this->gainResource("coins", $playerId, 2, $resArg);
        break;
      case "assistant-special":
        $this->undoSavePoint();
        // cascade to next
      case "assistant-silver":
      case "assistant-gold":
      case "assistant-refresh":
      case "exile":
      case "free-art":
        $this->setGameStateValue("special-research-done", 0);
        break;
      case "guard":
        $guards = $this->availableGuardians();
        if (count($guards) == 0) {
          break;
        }
        if (count($guards) == 1) {
          $this->overcomeGuard($guards[0], array(), true);
          break;
        }
        if (count($guards) == 2) {
          $this->setGameStateValue("special-research-done", 0);
          break;
        }
        throw new BgaUserException("More than 2 guards found");
        break;
      case "":
        break;
      default:
        $this->gainResource($stepBonus, $playerId, 1, $resArg);
        break;
    }

    $this->setGameStateValue("research-statue-done", 1);
    if ($statueEffect) {
      if ($researchType == "glass") {
        $this->setGameStateValue("research-statue-done", 0);
      }
      else {
        $this->gainResource("card", $playerId, 1, $resArg);
      }
    }

    $this->setGameStateValue("research-token-done", 1);
    $instaUse = false;
    if (count($researchBonus) === 1) {
      $this->setGameStateValue("research-token-done", 0);
      $bonus = array_values($researchBonus)[0];
      $instaUse = true;
      //throw new BgaUserException(JSON_ENCODE($b));
      switch($bonus["bonus_type"]) {
        case "upgrade":  case "exile":
          $instaUse = false;
          break;
        case "card":
          if ($stepBonus == "free-art") {
            $instaUse = false;
          }
          break;
      }
      $id = $bonus["id"];
    }
    else if (count($researchBonus) > 1) {
      $this->setGameStateValue("research-token-done", 0);
    }
    if ($instaUse) {
      $this->setGameStateValue("research-token-done", 1);
      $this->gamestate->nextState("research_bonus");
      $this->useToken($bonus["id"], "", true);
      $this->sqlWrapper->removeResearchToken($id);
    }
    else if (count($researchBonus) > 0) {
      $this->setGameStateValue("research-token-done", 0);
      $this->gamestate->nextState("research_bonus");
    }
    else {
      $this->gamestate->nextState("research_bonus");
    }

    if ($this->researchDone() && $this->gamestate->getCurrentMainState()->name == "researchBonus") {
      $this->gamestate->nextState("research_done");
    }
  }
  function clickTempleTile($num) {
    $this->checkAction("getTempleTile");
    $this->getTempleTile($num);
    $this->gamestate->nextState("main_action_done");
  }
  function getTempleTile($num) {
    $cost = $this->gameData->templeTileCost($num);
    $playerId = $this->getActivePlayerId();
    $glassResearch = $this->sqlWrapper->getPlayerResearch($playerId)["research_glass"];
    if ($glassResearch < 14) {
      throw new BgaUserException(clienttranslate("You must reach the top of research track with your magnifying glass before getting temple tiles"));
    }
    foreach ($cost as $resName => $amt) {
      $this->gainResource($resName, $playerId, -$amt, array("component" => "temple", "num" => $num));
    }
    $color = $this->gameData->templeTileColor($num);
    $tileAmt = $this->sqlWrapper->getTempleTileAmt($num);
    if ($tileAmt <= 0) {
      throw new BgaUserException(clienttranslate("There is no more temple tiles in this stack"));
    }
    $colorTexts = [
      "bronze" => clienttranslate("bronze"),
      "silver" => clienttranslate("silver"),
      "gold" => clienttranslate("gold")
    ];
    $notif = ["msg" => clienttranslate('${player_name} gets a ${colorText} temple tile'), "colorText" => $colorTexts[$color]];
    $this->sqlWrapper->setTempleTileToPlayer($playerId, $num, $color, $notif);
    $this->incStat(1, "temple", $playerId);
    $this->incStat(1, "temple-".$color, $playerId);
  }
  function useToken($id, $arg = "", $noCheck = false) {
    if (!$noCheck) {
      $this->checkAction("useResearchToken");
    }
    $playerId = $this->getActivePlayerId();
    $trackPos = $this->sqlWrapper->getPlayerResearch($playerId)["research_".$this->researchType()];
    $bonus = $this->sqlWrapper->getResearchBonusFromId($id);
    if ($bonus["track_pos"] != $trackPos) {
      throw new BgaUserException(clienttranslate("You cannot use this bonus"));
    }

    switch($bonus["bonus_type"]) {
      case "upgrade":
        $this->upgrade($arg, true);
        break;
      case "exile":
        $this->exile($arg);
        break;
      default:
        $this->gainResource($bonus["bonus_type"], $playerId, 1, array("component" => "research", "id" => $trackPos));
        break;
    }

    $this->incStat(1, "tokens-used", $playerId);

    $this->sqlWrapper->removeResearchToken($id);

    $this->setGameStateValue("research-token-done", 1);
    if ($this->researchDone()) {
      $this->gamestate->nextState("research_done");
    }
  }
  function researchType() {
    return $this->getGameStateValue("research-curr-type") == "1" ? "book" : "glass";
  }
  function currentSpecialResearch() {
    if ($this->gamestate->getCurrentMainState()->name != "researchBonus") {
      return "";
    }
    $playerId = $this->getActivePlayerId();
    $space = $this->sqlWrapper->getPlayerResearch($playerId)["research_".$this->researchType()];
    $step = $this->gameData->researchStep($space);

    if ($step == 8) {
      return "";
    }
    return $this->gameData->researchBonus($step, $this->researchType() == "book");
  }
  function researchDone() {
    return $this->getGameStateValue("special-research-done") == "1" && $this->getGameStateValue("research-token-done") == "1" && $this->getGameStateValue("research-statue-done") == "1";
  }
  function clientUpgrade($type) {
    $this->checkAction("upgrade");
    $this->upgrade($type);
  }
  function upgrade($type, $paid = false) {
    $playerId = $this->getActivePlayerId();
    switch($type) {
      case 1:
        $this->gainResource("tablet", $playerId, -1);
        $this->gainResource("arrowhead", $playerId, 1);
        break;
      case 2:
        $this->gainResource("arrowhead", $playerId, -1);
        $this->gainResource("jewel", $playerId, 1);
        break;
      case 0:
        break;
      default:
        throw new BgaUserException("Invalid upgrade argument $type");
    }
    if (!$paid) {
      switch($this->gamestate->getCurrentMainState()->name) {
        case "idolUpgrade":
          $this->revealLocation();
          break;
        case "selectAction":
          break;
        default:
          throw new BgaUserException("Cannot use effect ".$this->gamestate->getCurrentMainState()->name);
      }
    }

  }



  function cancelIdolExile() {
    $this->idolExile("cancel");
  }
  function cancelShellDiscard() {
    $this->checkAction("cancelShell");
    $this->gainResource("jewel", $this->getActivePlayerId(), -1);
    $this->setGameStateValue("art-active", -1);
    $this->gamestate->nextState("discard_done");
  }

  function cancelExile() {
    $this->checkAction("exile");
    $this->exile("cancel");
  }
  function skipArt() {
    $this->checkAction("skipArt");
    $this->gamestate->nextState("skipArt");
  }

  function exiledItems() {
    return array("cards" => $this->sqlWrapper->getPublicCards(null, 'discard', 'item'));
  }

  function stNextRound() {


    $this->notifyAllPlayers("nextRound", clienttranslate("Setting up next round"), array());
    //$this->activeNextPlayer();

    $allSites = $this->sqlWrapper->getAllSites();
    $guardedMeeple = [];
    foreach ($allSites as $site) {
      if ($site["threat"]) {
        foreach ($site["slots"] as $meeple) {
          if (!is_null($meeple))
            array_push($guardedMeeple, $meeple);
        }
      }
    }

    foreach($guardedMeeple as $playerMeeple) {
      if ($this->effectActive($playerMeeple, Effect::War_Mask)) {
        $this->notifyAllPlayers("noFear", clienttranslate('${player_name} does not get fear thanks to the War Mask'), array("player_name" =>$this->loadPlayersBasicInfos()[$playerMeeple]["player_name"]));
      }
      else {
        $this->gainResource("fear", $playerMeeple, 1);
      }
    }
    $this->sqlWrapper->resetPlayerEffects();

    if (intval($this->getGameStateValue("round")) >= (($this->debugMode())? "2" : "5")) {
      $this->gameEnd();
      return;

    }
    $this->sqlWrapper->clearBoardSlots(["msg" => clienttranslate("Returning all archaeologists home")]);
    $firstRound = $this->getGameStateValue("round") == "0";

    if ($firstRound) {
      $this->gamestate->nextState("decideKeep");
      $this->gamestate->nextState("allDiscarded");
    }
    else {
      $playersToActivate = [];
      foreach ($this->loadPlayersBasicInfos() as $playerId => $player) {
        $handCards = $this->sqlWrapper->getCards($playerId, 'hand');
        if (count($handCards) > count($this->filterFearCards($handCards))) {
          array_push($playersToActivate, $playerId);
        }
      }
      $this->gamestate->nextState("decideKeep");
      $this->gamestate->setPlayersMultiactive($playersToActivate, "allDiscarded");
    }
  }

  function confirmKeep($cardsToKeep) {
    $this->checkAction("confirmKeep");
    $playerId = $this->getCurrentPlayerId();  // !! not active, cuz multiactive state
    //throw new BgaUserException(json_encode($cardsToKeep));
    $cards = $this->sqlWrapper->getCards($playerId, 'hand');
    $keepCards = [];
    foreach ($cards as $card) {
      if (in_array($card['id'], $cardsToKeep)) {
        array_push($keepCards, $card);
      }
    }

    foreach ($keepCards as $card) {
      $notif = [["msg" => ''], null];
      $this->sqlWrapper->moveCard($card, $playerId, 'keep', $notif);
    }

    $this->gamestate->setPlayerNonMultiactive($playerId, "allDiscarded");
  }
  function stNextRoundCont() {
    $firstRound = $this->getGameStateValue("round") == "0";
    foreach ($this->loadPlayersBasicInfos() as $playerId => $player) {
      $cardsKept = $this->sqlWrapper->getCards($playerId, 'keep');
      $cardsKeptCount = count($cardsKept);

      $cards = $this->sqlWrapper->getCards($playerId, 'hand');
      foreach ($cards as $card) {
        $notif =[["msg" => clienttranslate('${playerName} discards ${cardName}')]];
        $this->sqlWrapper->moveCard($card, $playerId, 'play', $notif);
      }

      if ($cardsKeptCount > 0) {
        $notif = [
          ["msg" => ""],
          ["msg" => clienttranslate('${playerName} decides to keep ${cardAmt} cards to the next round'), "cardAmt" => $cardsKeptCount, "playerName" => $player["player_name"]]
        ];
        $this->sqlWrapper->moveCards($playerId, 'keep', 'hand', $notif);
      }
    }

    if (!$firstRound) {
      $this->notifyAllPlayers("shufflePlay", clienttranslate("Shuffling cards from play area to the bottom of the deck"), array());

      // put play to bottom of deck
      foreach($this->loadPlayersBasicInfos() as $playerId => $player) {
        $playCards = $this->sqlWrapper->getCards($playerId, 'play');
        shuffle($playCards);
        foreach ($playCards as $card) {
          $this->sqlWrapper->moveCard($card, $playerId, 'deck');
        }
      }
    }

    foreach($this->loadPlayersBasicInfos() as $playerId => $player) {
      $assistants = $this->sqlWrapper->getPlayerAssistants($playerId);
      foreach ($assistants as $assistant) {
        $this->sqlWrapper->changeAssistantUsed($assistant["num"], false);
      }
    }
    $this->notifyAllPlayers("refreshAll", clienttranslate("Everyone refreshes their assistants"), array());

    if (!$firstRound) {
      $this->exileStaffCards();
    }

    $this->incGameStateValue("round", 1);

    $this->notifyAllPlayers("moveStaff", clienttranslate('Moving the moon staff to round ${roundNo}'), array("roundNo" => $this->staffPosition()));

    $this->refillCards();

    if (!$firstRound) {
      $this->gamestate->changeActivePlayer($this->getGameStateValue("start-player"));
      $this->activeNextPlayer();
      $this->setGameStateValue("start-player", $this->getActivePlayerId());
      $this->notifyAllPlayers("passStartMarker", clienttranslate('${player_name} receives the start player marker'), array(
        "player_name" => $this->getActivePlayerName(),
        "player_id" => $this->getActivePlayerId()
      ));

      $this->activePrevPlayer();  // activeNextPlayer on nextPlayer state
    }


    foreach($this->loadPlayersBasicInfos() as $playerId => $player) {
      $cardAmt = 5 - count($this->sqlWrapper->getCards($playerId, 'hand'));
      $this->gainResource("card", $playerId, $cardAmt);
      $this->sqlWrapper->setPlayerPass($playerId, false, ["msg" => ""]);
    }

    $this->gamestate->nextState('nextPlayer');
  }
  function categoryText($category) {
    return array(
    "research" => clienttranslate("research"),
    "temple" => clienttranslate("temple tiles"),
    "idols" => clienttranslate("idols and empty slots"),
    "guardians" => clienttranslate("overcame guardians"),
    "cards" => clienttranslate("items and artifacts"),
    "fear" => clienttranslate("fear"),
    )[$category];
  }
  function finalScoring() {
    $this->notifyAllPlayers("startScoring", "", array());
    foreach(["research", "temple", "idols", "guardians", "cards", "fear"] as $category) {
      foreach ($this->loadPlayersBasicInfos() as $playerId => $player) {
        $score = $this->score($category, $playerId);
        if ($score != 0) {
          $notif = ["msg" => clienttranslate('${player_name} scores ${score} for ${categoryText}'), "categoryText" => $this->categoryText($category)];
          $this->sqlWrapper->setPlayerScore($playerId, $score, $category, $notif);
        }
        $this->setStat($score, "score-".$category, $playerId);
      }
    }
    foreach ($this->loadPlayersBasicInfos() as $playerId => $player) {
      $playerResearch = $this->sqlWrapper->getPlayerResearch($playerId);
      $this->setStat($this->score("art", $playerId), "score-art", $playerId);
      $this->setStat($this->score("item", $playerId), "score-item", $playerId);

      $cost = 0;
      $winsTies = false;
      foreach ($this->sqlWrapper->getCards($playerId, NULL, 'item') as $card) {
        $cost += $this->gameData->cardCost($card["info"]);
        if ($card["info"] == Item::Fancy_Tea_Set) {
          $winsTies = true;
        }
      }
      $this->setStat($cost, "cost-item", $playerId);
      $cost = 0;
      foreach ($this->sqlWrapper->getCards($playerId, NULL, 'art') as $card) {
        $cost += $this->gameData->cardCost($card["info"]);
      }
      $this->setStat($cost, "cost-art", $playerId);

      $this->setStat($this->gameData->researchStep($playerResearch["research_book"]), "book-step", $playerId);
      $this->setStat($this->gameData->researchStep($playerResearch["research_glass"]), "glass-step", $playerId);

      $auxScore = $winsTies ? 1000 : 0;
      if ($this->gameData->researchStep($playerResearch["research_glass"]) == 8) {
        $auxScore += 100 * (5 - $playerResearch["temple_rank"]);
      }
      $auxScore += $this->score("research", $playerId);
      $this->sqlWrapper->setPlayerScoreAux($playerId, $auxScore);
    }

  }

  function score($category, $playerId) {
    $score = 0;
    switch($category) {
      case "research":
        $playerResearch = $this->sqlWrapper->getPlayerResearch($playerId);
        $score =
          $this->gameData->stepPoints(true, $this->gameData->researchStep($playerResearch["research_book"])) +
          $this->gameData->stepPoints(false, $this->gameData->researchStep($playerResearch["research_glass"]), $playerResearch["temple_rank"]);
        break;
      case "temple":
        $playerResearch = $this->sqlWrapper->getPlayerResearch($playerId);
        $score = $playerResearch["temple_bronze"] * 2 + $playerResearch["temple_silver"] * 6 + $playerResearch["temple_gold"] * 11;
        break;
      case "idols":
        $playerResources = $this->sqlWrapper->getPlayerResources($playerId);
        $score = [12, 13, 13, 12, 10][$playerResources["idol_slot"]] + 3 * $playerResources["idol"];
        break;
      case "guardians":
        $score = (count($this->sqlWrapper->getBoons($playerId, true)) + count($this->sqlWrapper->getBoons($playerId, false))) * 5;
        break;
      case "cards":
        foreach ($this->sqlWrapper->getCards($playerId) as $card) {
          $cardInfo = $card["info"];
          if ($cardInfo->type() != 'basic') {
            $score += $this->gameData->cardPoints($cardInfo);
          }
        }
        break;
      case "fear":
        foreach ($this->filterFearCards($this->sqlWrapper->getCards($playerId, NULL)) as $card) {
          $score += $this->gameData->cardPoints($card["info"]);
        }
        break;
      case "item":
        foreach ($this->sqlWrapper->getCards($playerId, NULL, 'item') as $card) {
          $score += $this->gameData->cardPoints($card["info"]);
        }
        break;
      case "art":
        foreach ($this->sqlWrapper->getCards($playerId, NULL, 'art') as $card) {
          $score += $this->gameData->cardPoints($card["info"]);
        }
        break;
    }
    return $score;
  }

  function stCheckLastPlayer() {
    if (!$this->researchDone()) {
      $this->gamestate->nextState("researchRemains");
      return;
    }
    $passedNum = $this->sqlWrapper->getPlayersPassedStatus()["active"];
    if ($passedNum == 1) {
      $this->notifyAllPlayers("endTurn", "");
      $this->gamestate->nextState("turn_end");
    }
  }

  function stNextPlayer() {
    $this->setGameStateValue("art-active", -1);
    $this->refillCards();
    $this->resetDiscount(true);
    $this->resetTravelTokens($this->getActivePlayerId());
    $this->giveExtraTime($this->getActivePlayerId());
    $this->setGameStateValue("special-research-done", 1);
    $this->setGameStateValue("research-statue-done", 1);
    $this->setGameStateValue("research-token-done", 1);
    $ingameNum = $this->sqlWrapper->getPlayersPassedStatus()["active"];
    if ($ingameNum == 0) {
      $this->gamestate->nextState('allPassed');

      return;
    }

    do {
      $this->activeNextPlayer();

    } while (!$this->sqlWrapper->getPlayersPassedStatus()[$this->getActivePlayerId()]);
    if ($ingameNum > 1) {

      $this->undoSavePoint();
    }
    $this->gamestate->nextState('playerActivated');
  }

  function getGameProgression()
  {
    $progress = 20 * ($this->getGameStateValue("round") - 1);
    $players = $this->loadPlayersBasicInfos();
    $totalMeeple = count($players) * 2;
    $freeMeeple = 0;
    foreach ($players as $playerId => $player) {
      $freeMeeple += $this->freeWorkerAmt($playerId);
    }
    $progress += 20 * (1 - ($freeMeeple / $totalMeeple));
    return $progress;
  }





  function pass($force = false) {
    if (!$force) {
      $this->checkAction("pass");
    }
    $playerId = $this->getActivePlayerId();
    $notif = ["msg" => clienttranslate('${player_name} passes'), "player_name" => $this->loadPlayersBasicInfos()[$playerId]["player_name"]];
    $this->sqlWrapper->setPlayerPass($playerId, true, $notif);

    $this->gamestate->nextState("turn_end");
    //throw new BgaUserException("here");
    if ($this->gamestate->getCurrentMainState()->name == "selectAction" && $this->sqlWrapper->getPlayersPassedStatus()["active"] > 0) {
      $this->undoSavePoint();
    }

  }
  function undo() {
    $this->checkAction("undo");
    $this->undoRestorePoint();
  }
  function endTurn() {
    $playerId = $this->getActivePlayerId();
    $this->checkAction("endTurn");
    //throw new BgaUserException("here");
    $this->notifyAllPlayers("endTurn", clienttranslate('${player_name} ends his turn'),
    array("player_name" => $this->loadPlayersBasicInfos()[$playerId]["player_name"]));
    $this->gamestate->nextState("turn_end");

  }

  function gameEnd() {
    $this->gamestate->nextState('gameEnd');
    foreach ($this->loadPlayersBasicInfos() as $playerId => $player) {
      $notif = [["msg" => ""]];
      $this->sqlWrapper->moveCards($playerId, 'hand', 'play', $notif);
      $this->sqlWrapper->moveCards($playerId, 'deck', 'play', $notif);
    }
    $this->finalScoring();
    $this->gamestate->nextState('scoringDone');
  }

  function resetDiscount($hard = false) {
    $toReset = ["coins", "compass", "tablet", "arrowhead", "jewel", "idol", "idol_slot"];
    if ($hard) {
      $toReset = array_merge($toReset, ["ship", "car", "boot", "plane"]);
    }
    foreach($toReset as $res) {
      $this->setGameStateValue("discount-$res", 0);
    }
  }

  function resetTravelTokens($playerId) {
    $resources = $this->sqlWrapper->getPlayerResources($playerId);
    $total = 0;
    foreach ([BOOT, SHIP, CAR, PLANE] as $token) {
      $amt = $resources[$token];
      if ($amt > 0) {
        $this->sqlWrapper->increasePlayerResource($playerId, $token, -$amt, NULL, ["msg" => ""]);
      }
      $total += $amt;
    }
    if ($total > 0) {
      $this->notifyAllPlayers("travelVanish", clienttranslate('All travel icons of ${player_name} vanish'),
      array("player_name" => $this->loadPlayersBasicInfos()[$playerId]["player_name"]));
    }
  }

  function resText($resName) {
    return array(
      "coins" => clienttranslate("coin"),
      "idol" => clienttranslate("idol"),
      "compass" => clienttranslate("compass"),
      "tablet" => clienttranslate("tablet"),
      "arrowhead" => clienttranslate("arrowhead"),
      "jewel" => clienttranslate("jewel"),
      "idol_slot" => clienttranslate("idol slot"),
      BOOT => clienttranslate("boot token"),
      SHIP => clienttranslate("ship token"),
      CAR => clienttranslate("car token"),
      PLANE => clienttranslate("plane token")
    )[$resName];
  }

  function gainResource($resName, $player, $amt, $source = NULL) {
    if ($player == -1) {
      $player = $this->getActivePlayerId();
    }
    if ($resName === "fear") {
      for ($i = 0; $i < $amt; $i++) {
        $notifs =[["msg" => clienttranslate('${player_name} gains a fear')]];
        $this->sqlWrapper->createCards([Basic::Fear], $player, 'play', $notifs);
        $this->incStat(1, "gained-fear", $player);
      }
      return;
    }
    if ($resName === "card") {
      for ($i = 0; $i < $amt; ++$i) {
        $this->drawCard($player);
      }
      $this->notifyAllPlayers("drawCards", clienttranslate('${player_name} draws ${amt} cards'), array(
        "player_name" => $this->loadPlayersBasicInfos()[$player]["player_name"],
        "amt" => $amt,
        "player_id" => $player
      ));
      return;
    }
    $travel = in_array($resName, [BOOT, SHIP, CAR, PLANE]);
    if ($amt < 0 && !$travel) {
      $discount = $this->getGameStateValue("discount-$resName");
      if ($discount) {
        $effectiveDiscount = min(abs($amt), $discount);
        $this->notifyAllPlayers("discount", clienttranslate('${amtText} ${resName} is covered by discount'),
        array(
        "i18n" => ["resText"],
        "amtText" => $effectiveDiscount,
        "resName" => $resName,
        "resText" => $this->resText($resName)
        ));
        $amt += $effectiveDiscount;

        $this->incGameStateValue("discount-$resName", -$effectiveDiscount);
      }
    }

    $current = $this->sqlWrapper->getPlayerResources($player)[$resName];
    if ($current + $amt < 0) {
      throw new BgaUserException(clienttranslate("Not enough ").$this->resText($resName));
    }
    if ($resName == "idol_slot" && $current + $amt > 4) {
      throw new BgaUserException(clienttranslate("No idol in slots"));
    }
    if ($amt != 0) {
      $notif = [
        "msg" => '${player_name} ${verb} ${amtText} ${resText}',
        "resText" => $this->resText($resName),
        "verb" => $amt < 0 ? clienttranslate("pays") : clienttranslate("gains"),
        "amtText" => abs($amt)
      ];
      $this->sqlWrapper->increasePlayerResource($player, $resName, $amt, $source, $notif);
      if ($amt > 0 && $resName != "idol_slot" && !$travel) {
        $this->incStat($amt, "gained-".$resName, $player);
      }
    }
  }

  function moveIdol($player, $amt) {
    $current = $this->sqlWrapper->getPlayerResources($player);
    if ($current["idol"] + $amt < 0) {
      throw new BgaUserException(clienttranslate("Not enough ").$this->resText("idol"));
    }
    if ($current["idol_slot"] + $amt < 0) {
      throw new BgaUserException(clienttranslate("Not enough ").$this->resText("idol_slot"));
    }
    if ($current["idol_slot"] + $amt > 4) {
      throw new BgaUserException(clienttranslate("No idol in slots"));
    }
    if ($amt != 0) {
      $notif = [
        "msg" => '${player_name} ${verb} ${amtText} idol',
        "verb" => $amt < 0 ? clienttranslate("uses") : clienttranslate("gets back"),
        "amtText" => abs($amt)
      ];
      $this->sqlWrapper->increaseIdolUse($player, $amt, $notif);
      if ($amt > 0) {
        $this->incStat($amt, "gained-idol", $player);
      }
    }
  }

//////////////////////////////////////////////////////////////////////////////
//////////// Zombie
////////////

  /*
    zombieTurn:

    This method is called each time it is the turn of a player who has quit the game (= "zombie" player).
    You can do whatever you want in order to make sure the turn of this player ends appropriately
    (ex: pass).

    Important: your zombie code will be called when the player leaves the game. This action is triggered
    from the main site and propagated to the gameserver from a server, not from a browser.
    As a consequence, there is no current player associated to this action. In your zombieTurn function,
    you must _never_ use getCurrentPlayerId() or getCurrentPlayerName(), otherwise it will fail with a "Not logged" error message.
  */

  function zombieTurn( $state, $active_player )
  {
    $statename = $state['name'];

    if ($state['type'] === "activeplayer") {
      switch ($statename) {
        default:
          $this->pass(true);
          break;
      }

      return;
    }

    if ($state['type'] === "multipleactiveplayer") {
      // Make sure player is in a non blocking status for role turn
      $this->gamestate->setPlayerNonMultiactive( $active_player, '' );

      return;
    }

    throw new feException( "Zombie mode not supported at this game state: ".$statename );
  }

///////////////////////////////////////////////////////////////////////////////////:
////////// DB upgrade
//////////

  /*
    upgradeTableDb:

    You don't have to care about this until your game has been published on BGA.
    Once your game is on BGA, this method is called everytime the system detects a game running with your old
    Database scheme.
    In this case, if you change your Database scheme, you just have to apply the needed changes in order to
    update the game database and allow the game to continue to run with your new version.

  */

  function upgradeTableDb( $from_version )
  {
    // $from_version is the current version of this game database, in numerical form.
    // For example, if the game was running with a release of your game named "140430-1345",
    // $from_version is equal to 1404301345

    // Example:
//    if( $from_version <= 1404301345 )
//    {
//      // ! important ! Use DBPREFIX_<table_name> for all tables
//
//      $sql = "ALTER TABLE DBPREFIX_xxxxxxx ....";
//      $this->applyDbUpgradeToAllDB( $sql );
//    }
//    if( $from_version <= 1405061421 )
//    {
//      // ! important ! Use DBPREFIX_<table_name> for all tables
//
//      $sql = "CREATE TABLE DBPREFIX_xxxxxxx ....";
//      $this->applyDbUpgradeToAllDB( $sql );
//    }
//    // Please add your future database scheme changes here
//
//

    //only for alpha naraksurpriseshipment, options ID changed
    if ($from_version <= 2612031814) {
      $surpriseShipmentOption = $this->bga->tableOptions->get(101);
      $distributionHackOption = $this->bga->tableOptions->get(102);
      $this->bga->tableOptions->set(103, $surpriseShipmentOption);
      $this->bga->tableOptions->set(130, $distributionHackOption);
    }

    if ($from_version <= 2609130043) {
      //Set global for small site with 'buyfreeitem' effect
      $this->setGameStateValue("free-item-site-id", 1);

      $variables = [
        31 => 'warmask-played',
        32 => 'ocarina-played',
      ];

      $globals = [];
      foreach ($variables as $idx => $token) {
        $values = self::getObjectListFromDB("SELECT * FROM global WHERE global_id = $idx");
        $globals[$token] = (count($values) > 0 )? $values[0]['global_value'] : 0;
      }

      //New Effects Globals
      $this->sqlWrapper->initPlayerEffects();

      //Old War Mask
      if ($globals["warmask-played"] == "1") {
        foreach ($this->loadPlayersBasicInfos() as $playerId => $infos) {
          $cards = $this->sqlWrapper->getCards($playerId, 'play', 'art');
          foreach ($cards as $card) {
            if ($card["info"] == Artifact::War_Mask) {
              $this->sqlWrapper->setPlayerEffects($playerId, Effect::War_Mask);
              break;
            }
          }
        }
      }
      //Old Guardian's Ocarina
      if ($globals["ocarina-played"] == "1") {
        foreach ($this->loadPlayersBasicInfos() as $playerId => $infos) {
          $cards = $this->sqlWrapper->getCards($playerId, 'play', 'art');
          foreach ($cards as $card) {
            if ($card["info"] == Artifact::Guardians_Ocarina) {
              $this->sqlWrapper->setPlayerEffects($playerId, Effect::Guardians_Ocarina);
              break;
            }
          }
        }
      }

      //Set global argument "gold" needed for "artActivateAss" state
      if ($this->gamestate->getCurrentMainState()->name == "artActivateAss") {
        $artActive = $this->getGameStateValue("art-active");
        if ($artActive >= 0) {
          $artifact = Artifact::from($artActive);
          if ($artifact == Artifact::Ancient_Wine) {
            $this->setGameStateValue("art-active-assistant-gold", 1);
          }
          if ($artifact == Artifact::Coconut_Flask) {
            $this->setGameStateValue("art-active-assistant-gold", 0);
          }
        }
      }

      //Special 'Statue' research
      $this->setGameStateValue("research-statue-done", 1);

      //Special 'Feathers' research
      $this->sqlWrapper->initFeathers(array_keys($this->loadPlayersBasicInfos()));

      //Extra action
      $this->sqlWrapper->unsetExtraAction();

      //Set global argument "opponent" needed for "artActivateAss" state
      $this->setGameStateValue("art-active-assistant-players", 0);
    }
  }
}
