<?php

class CardEffects {
  public function __construct($game, $playerId) {
    $this->game = $game;
    $this->playerId = $playerId;
  }
  public function cardEffect($card, $cardId, $arg = "", $fromHand = false) {
    $this->activeCard = $cardId;
    if ($card->type() == "art") {
      $this->artEffect($card, $arg, $fromHand);
    }
    else if ($card->type() == "item") {
      $this->itemEffect($card, $arg);
    }
    else if ($card->type() == "basic") {
      $this->basicEffect($card);
    }
  }

  function gainCardResource($resName, $amt) {
    $this->game->gainResource($resName, $this->playerId, $amt, $this->origin());
  }
  function origin($resName, $amt) {
    return array("component" => "card", "arg" => $this->activeCard);
  }
  function artEffect($artifact, $arg, $fromHand) {
    $game = $this->game;
    $game->gamestate->nextState("playArt");

    $resolver = new Resolver();
    $resolvingSteps = [];
    $addStep = function ($type, $args) use (&$steps){
      array_push($resolvingSteps, (object)["type" => $type, "args" => $args]);
    };

    $choice = true;
    switch($artifact) {
      case Artifact::Pathfinders_Sandals:
      case Artifact::Pathfinders_Staff:
      case Artifact::Pathfinders_Mantle:
        $movement = JSON_DECODE($arg);
        $to = $movement->to;
        $from = $movement->from;
        $site = $game->sqlWrapper->getSite($to);
        if (($artifact == Artifact::Pathfinders_Sandals && !$game->checkSiteSize($site, ["basic"])) ||
            ($artifact == Artifact::Pathfinders_Staff && !$game->checkSiteSize($site, ["basic", "small"])) ||
            ($artifact == Artifact::Pathfinders_Mantle && !$game->checkSiteSize($site, ["small", "big"]))) {
          throw new BgaUserException(clienttranslate("The site you are trying to move to is not valid"));
        }
        $game->moveToSite($to, [], $from);
        break;
      case Artifact::War_Mask:
        $this->gainCardResource("arrowhead", 1);
        $game->sqlWrapper->setPlayerEffects($this->playerId, Effect::War_Mask);
        break;
      case Artifact::Treasure_Chest:
        $this->gainCardResource("card", 1);
        $this->gainCardResource("coins", 1);
        break;
      case Artifact::Ritual_Dagger:
        $game->exile($arg);
        $this->gainCardResource("arrowhead", 1);
        break;
      case Artifact::Crystal_Earring:
        if (count($game->sqlWrapper->getCards($this->playerId, 'deck')) == 0) {
          $game->artDone();
        }
        for ($i = 0; $i < $arg; ++$i) {
          $game->drawCard($this->playerId, false, "earring");
        }
        $game->gamestate->nextState("earring");
        break;
      case Artifact::Mortar:
        $game->exile($arg);
        $this->gainCardResource("coins", 2);
        break;
      case Artifact::Serpents_Gold:
        $this->gainCardResource("fear", 1);
        $this->gainCardResource("coins", 4);
        break;
      case Artifact::Serpent_Idol:
        $this->gainCardResource("fear", 1);
        $this->gainCardResource("jewel", 1);
        break;
      case Artifact::Monkey_Medallion:
        $args = JSON_DECODE($arg, true);
        $payment = isset($args["payment"]) ? $args["payment"] : [];
        $game->setGameStateValue("discount-coins", 9999);
        $card = $game->sqlWrapper->getCardFromId($args["cardId"]);
        if ($card["position"] != "supply" || $card["info"]->type() != "item") {
          throw new BgaUserException(clienttranslate("You must select an item from the supply"));
        }
        $game->buyCard($args["cardId"], $payment, true, false, ["type" => "card", "id" => $this->activeCard], false);
        $game->resetDiscount();
        break;
      case Artifact::Idol_of_AraAnu:
        $game->setGameStateValue("discount-jewel", 1);
        $arg = JSON_DECODE($arg);
        if (isset($arg->temple)) {
          $game->getTempleTile($arg->temple);
          $game->artDone();
        }
        else {
          $game->research($arg);
        }
        $game->resetDiscount();
        break;
      case Artifact::Inscribed_Blade:
        $args = JSON_DECODE($arg);
        if ($args->discount == "arrowhead") {
          $game->setGameStateValue("discount-arrowhead", 1);
        }
        else {
          $game->setGameStateValue("discount-tablet", 2);
        }
        if (isset($args->temple)) {
          $game->getTempleTile($args->temple);
          $game->artDone();
        } 
        else {
          
          $game->research($args->research);
        }
        $game->resetDiscount();
        break;
      case Artifact::Guardians_Ocarina:
        $sites = JSON_DECODE($arg);
        $game->moveToSite("home", "", $sites[0]);
        $game->sqlWrapper->setPlayerEffects($this->playerId, Effect::Guardians_Ocarina);
        break;
      case Artifact::Tigerclaw_Hairpin:
        $arg = JSON_DECODE($arg);
        $siteId = $arg->site;
        $exile = $arg->exile;
        $game->exile($exile);
        $site = $game->sqlWrapper->getSite($siteId);
        if (!$game->isUnoccupied($site)) {
          throw new BgaUserException(clienttranslate("That is not an unoccupied basecamp site"));
        }
        if (!$game->checkSiteSize($site, ["basic"])) {
          throw new BgaUserException(clienttranslate("That is not a basecamp site"));
        }
        $game->siteEffect("basic", $site["location_num"]);
        break;
      case Artifact::War_Club:
        $sites = JSON_DECODE($arg);
        $game->freeOvercome($sites[0]);
        break;
      case Artifact::Sundial:
        if ($arg == "pass") {
          $this->gainCardResource("jewel", 1);
          $game->pass(true);
          return;
        }
        else {
          $this->gainCardResource("tablet", 2);
          $game->artDone();
        }
        break;
      case Artifact::Traders_Scales:
        addStep(ResolverType::UpgradeResource, []);
        addStep(ResolverType::GainResource, ["res" => "coins", "amt" => 3, "origin" => $this->origin()]);
        // $choices = JSON_DECODE($arg);
        // if (count($choices) != 1) {
          // throw new BgaUserException("Invalid upgrade count");
        // }
        // $game->upgrade($choices[0], true);
        // $this->gainCardResource("coins", 3);
        break;
      case Artifact::Hunting_Arrows:
        $this->gainCardResource("fear", 1);
        $this->gainCardResource("arrowhead", 2);
        break;
      case Artifact::Coconut_Flask:
        $this->gainCardResource("coins", 2);
        $game->setGameStateValue("art-active", $artifact->value);
        $game->setGameStateValue("art-active-assistant-gold", 0);
        $game->setGameStateValue("art-active-assistant-players", 0);
        $game->gamestate->nextstate("activateAss");
        break;
      case Artifact::Cleansing_Cauldron:
        $this->gainCardResource("card", 1);
        $game->gamestate->nextstate("artExile");
        break;
      case Artifact::Ancient_Wine:
        $this->gainCardResource("coins", 1);
        $game->setGameStateValue("art-active", $artifact->value);
        $game->setGameStateValue("art-active-assistant-gold", 1);
        $game->setGameStateValue("art-active-assistant-players", 0);
        $game->gamestate->nextstate("activateAss");
        break;
      case Artifact::Decorated_Horn:
        $args = JSON_DECODE($arg);
        $old = $args->oldAss;
        $new = $args->newAss;
        $oldAss = $game->sqlWrapper->getAssistantFromNum($old);
        if ($oldAss["in_hand"] != $this->playerId) {
          throw new BgaUserException(clienttranslate("You must select an assistant from your board"));
        }
        $newAss = $game->sqlWrapper->getAssistantFromNum($new);
        if ($newAss["in_hand"]) {
          throw new BgaUserException(clienttranslate("You must select an assistant from a stack"));
        }
        $slot = $newAss["in_offer"];
        $gold = $oldAss["gold"];

        $stackId = $newAss["in_offer"];
        $assistants = $game->sqlWrapper->getAssistantsStack($stackId);
        $numAssistants = count($assistants);
        if ($numAssistants == 0) {
          throw new BgaUserException(clienttranslate("No assistant available in this stack"));
        }
        if ($assistants[0]["num"] != $args->newAss) {
          throw new BgaUserException(clienttranslate("trying to get assistant that is not at the top of the deck"));
        }
        if ($newAss["in_offer"] == 4) {
          throw new BgaUserException(clienttranslate("You must select an assistant from one of the 3 stacks at the bottom right of the board"));
        }

        $game->sqlWrapper->changeAssistantUpgarded($old, false);
        $game->sqlWrapper->changeAssistantUsed($old, false);
        $game->sqlWrapper->swapAssistants($old, $new, $this->playerId, '${player_name} returns his assistant to the supply', clienttranslate('${player_name} got an assistant'), $numAssistants, $stackId);
        $game->sqlWrapper->changeAssistantUpgarded($args->newAss, $gold);
        break;
      case Artifact::Ornate_Hammer:
        $cards = $game->sqlWrapper->getCards(null, 'supply', 'item');
        if(count($cards) > 0) {
          $toExile = end($cards);
          $game->exile($toExile["id"], true);
        }
        $game->gamestate->nextState("discardSelect");
        break;
      case Artifact::Star_Charts:
        $this->gainCardResource("coins", -1);
        $siteIds = JSON_DECODE($arg);
        if (count($siteIds) != 2 || $siteIds[0] > 4 || $siteIds[1] > 4) {
          throw new BgaUserException(clienttranslate("You must select 2 basic sites"));
        }
        if ($siteIds[0] == $siteIds[1]) {
          throw new BgaUserException(clienttranslate("You must select 2 different sites"));
        }
        if ($siteIds[0] == 4) {
          $game->siteEffect("basic", $siteIds[1], true);
          $game->siteEffect("basic", $siteIds[0]);
        }
        else {
          $game->siteEffect("basic", $siteIds[0], true);
          $game->siteEffect("basic", $siteIds[1]);
        }
        break;
      case Artifact::Stone_Jar:
        $this->gainCardResource("card", 1);
        break;
      case Artifact::Passage_Shell:
        $game->setGameStateValue("discount-boot", 2);
        $game->gamestate->nextState("mayTravel");
        break;
      case Artifact::Ceremonial_Rattle:
        if (!$arg) {
          break;
        }

        $assistant = $game->sqlWrapper->getAssistantFromNum($arg);
        if($assistant['in_hand'] != $this->playerId) {
          throw new BgaUserException(clienttranslate("Nothing to do with that assistant right now"));
        }
        $game->refreshAssistant($arg);
        break;
      case Artifact::Sacred_Drum:
        $game->discardCard($arg);
        $assistants = $game->sqlWrapper->getPlayerAssistants($this->playerId);
        foreach($assistants as $assId => $ass) {
          if ($ass["ready"] == 0) {
            $game->refreshAssistant($ass["num"]);
          }
        }
        break;
      case Artifact::Traders_Coins:
        addStep(ResolverType::UpgradeResource, []);
        addStep(ResolverType::GainResource, ["res" => "coins", "amt" => 2, "origin" => $this->origin()]);
        // $choices = JSON_DECODE($arg);
        // if (count($choices) != 1) {
          // throw new BgaUserException("Invalid upgrade count");
        // }
        // $game->upgrade($choices[0], true);
        // $this->gainCardResource("coins", 2);
        break;
      case Artifact::Stone_Key:
        $game->moveIdol($this->playerId, 1);
        break;
      case Artifact::Obsidian_Earring:
        if (count($game->sqlWrapper->getCards($this->playerId, 'deck')) == 0) {
          $game->artDone();
        }
        for ($i = 0; $i < $arg; ++$i) {
          $game->drawCard($this->playerId, true, "earring");
        }
        $game->gamestate->nextState("earring");
        break;
      case Artifact::Guiding_Stone:
      case Artifact::Guiding_Skull:
        $size = "small";
        if ($artifact == Artifact::Guiding_Skull) {
          $size = "big";
          $this->gainCardResource("compass", -1);
        }
        $newSite = $game->sqlWrapper->getTopSiteDeck($size == "small");
        $game->notifyAllPlayers("siteReveal", clienttranslate('${player_name} reveals a ${size} location from the deck'), array(
          "size" => $size,
          "player_name" => $game->getActivePlayerName(),
          "player_id" => $this->playerId,
          "num" => $newSite["location_num"],
          "cardNum" => $artifact
        ));
        $game->sqlWrapper->setSiteOnBottomDeck($newSite["location_id"], $size);
        $game->undoSavePoint();
        $game->siteEffect($size, $newSite["location_num"]);
        break;
      case Artifact::Runes_of_the_Dead:
        $this->gainCardResource("fear", 1);
        $this->gainCardResource("coins", 1);
        $this->gainCardResource("tablet", 3);
        break;
      case Artifact::Guardians_Crown:
        $movement = JSON_DECODE($arg);
        $to = $movement->to;
        $from = $movement->from;
        $siteFrom = $game->sqlWrapper->getSite($from);
        if (!$game->isOccupied($siteFrom, $this->playerId) || !$siteFrom["threat"]) {
          throw new BgaUserException(clienttranslate("You did not select a valid guardian"));
        }
        $siteTo = $game->sqlWrapper->getSite($to);
        if (!$game->isUnoccupied($siteTo) || !$game->checkSiteSize($siteTo, ["basic", "small"])) {
          throw new BgaUserException(clienttranslate("You did not select a valid destination"));
        }
        if ($siteTo["threat"]) {
          throw new BgaUserException(clienttranslate("There is already a guardian there"));
        }
        $this->game->sqlWrapper->setGuardianPosition($siteFrom, $to, ["msg" => clienttranslate('${player_name} moves a guardian to another site')]);
        $game->siteEffect($siteTo["size"], $siteTo["location_num"]);
        break;
      case Artifact::Charmers_Flute:
        $choice = JSON_DECODE($arg);
        if ($choice->assistant) {
          $assistant = $game->sqlWrapper->getAssistantFromNum($choice->assNum);
          if ($assistant["in_hand"] != $this->playerId) {
            throw new BgaUserException(clienttranslate("You must select an assistant from your board"));
          }
          $game->refreshAssistant($choice->assNum);
        }
        else {
          $site = $game->sqlWrapper->getSite($choice->siteId);
          if ($game->isUnoccupiedByAnyOtherPlayer($site, $this->playerId)) {
            throw new BgaUserException(clienttranslate("You must select a site occupied by another player"));
          }
          if (!$game->checkSiteSize($site, ["small"])) {
            throw new BgaUserException(clienttranslate("That is not a small discovered site"));
          }
          $game->siteEffect($site["size"], $site["location_num"]);
        }
        break;
      case Artifact::Mirror_Stone:
        $sites = JSON_DECODE($arg);
        $site = $game->sqlWrapper->getSite($sites[0]);
        if ($game->isUnoccupied($site)) {
          throw new BgaUserException(clienttranslate("That is not an occupied site"));
        }
        if (!$game->checkSiteSize($site, ["basic", "small"])) {
          throw new BgaUserException(clienttranslate("That is not a basecamp or level 1 discovered site"));
        }
        $game->siteEffect($site["size"], $site["location_num"]);
        break;
      case Artifact::Ruby_Pedestal:
        $this->gainCardResource("idol_slot", 1);
        $this->gainCardResource("jewel", 1);
        break;
      case Artifact::Totem_of_Trade:
        $choices = JSON_DECODE($arg);
        if (count($choices) != 2) {
          throw new BgaUserException("Invalid upgrade count");
        }
        $game->upgrade($choices[0], true);
        $game->upgrade($choices[1], true);
        break;
      case Artifact::Waystones:
        $sites = JSON_DECODE($arg);
        $allSites = $game->sqlWrapper->getAllSites();

        $numSmall = count(array_filter($allSites, function ($site){
          return $site["discovered"] && ($site["size"] == "small");}
        ));

        if ($numSmall == 0) {
          throw new BgaUserException("Invalid number of sites selected");
        }

        $activate = ($numSmall == 1) ? $sites[0] : $sites[2];

        if ($numSmall > 1) {
          $from = $sites[0];
          $to = $sites[1];
          $siteFrom = $allSites[$from];
          $siteTo = $allSites[$to];
          if (!$siteFrom["discovered"] || !$game->checkSiteSize($siteFrom, ["small"]) || !$siteTo["discovered"] || !$game->checkSiteSize($siteTo, ["small"])) {
            throw new BgaUserException(clienttranslate("The sites you are trying to swap to are not valid"));
          }
          if ($siteFrom["location_id"] == $siteTo["location_id"]) {
            throw new BgaUserException(clienttranslate("You must select 2 different sites"));
          }
          if ($activate != $from && $activate != $to) {
            throw new BgaUserException(clienttranslate("You must activate a site that you swap"));
          }
          $game->sqlWrapper->swapSitesPosition($siteFrom, $to, $siteTo, $from, ["msg" => clienttranslate('${player_name} swap to sites')]);
        }

        $siteActivate = $allSites[$activate];
        $game->siteEffect($siteActivate["size"], $siteActivate["location_num"]);
        break;
      case Artifact::Turquoise_Statue:
      case Artifact::Albaster_Statue:
        $args = JSON_DECODE($arg);
        if ($artifact == Artifact::Turquoise_Statue) {
          $game->setGameStateValue("discount-arrowhead", 1);
        }
        else {
          $game->setGameStateValue("discount-tablet", 2);
        }
        if (isset($args->temple)) {
          $game->getTempleTile($args->temple);
          $game->setGameStateValue("research-statue-done", 0);
          $game->gamestate->nextState("research_bonus");
        }
        else {
          $game->research($args, false, null, true);
        }
        $game->resetDiscount();
        break;
      case Artifact::Untainted_Ruby:
        $countFears = count($game->filterFearCards($game->sqlWrapper->getCards($this->playerId, 'play')));
        if ($countFears == 0) {
          $this->gainCardResource("jewel", 1);
        }
        break;
      case Artifact::Sunstone_Amulet:
        $args = JSON_DECODE($arg, true);
        $payment = isset($args["payment"]) ? $args["payment"] : [];
        $game->setGameStateValue("discount-compass", 3);
        $card = $game->sqlWrapper->getCardFromId($args["cardId"]);
        if ($card["position"] != "supply" || $card["info"]->type() != "art") {
          throw new BgaUserException(clienttranslate("You must select an artifact from the supply"));
        }
        $game->buyCard($args["cardId"], $payment, false, false, ["type" => "card", "id" => $this->activeCard], true);
        $game->resetDiscount();
        break;
      case Artifact::Cursed_Runes:
        $this->gainCardResource("tablet", 2);
        if (intval($arg)) {
          $fearCards = $game->filterFearCards($game->sqlWrapper->getCards($this->playerId, 'play'));
          if (count($fearCards) == 0) {
            throw new BgaUserException(clienttranslate("You have no fear card in your play area"));
          }
          $notif =[["msg" => '${playerName} gets a fear card back in their hand']];
          $game->sqlWrapper->moveCard($fearCards[0], $this->playerId, 'hand', $notif);
        }
        break;
      case Artifact::Guardians_Maw:
        $args = JSON_DECODE($arg);
        if ($args->use) {
          $game->consumeGuard($args->num, $this->playerId);
          $this->gainCardResource("arrowhead", 2);
        }
        break;
      case Artifact::Sistrum:
        $args = JSON_DECODE($arg);
        $this->gainCardResource("arrowhead", 1);
        if ($args->use) {
          $game->gainGuardBack($args->num, $this->playerId);
        }
        break;
      case Artifact::Runechime:
        $args = JSON_DECODE($arg);
        $this->gainCardResource("tablet", 1);
        if ($args->use) {
          $game->gainGuardBack($args->num, $this->playerId);
        }
        break;
      case Artifact::Obsedian_Feathers:
        $this->gainCardResource("card", 1);
        $feathers = $game->sqlWrapper->getFeathers($this->playerId);
        $notif = ["msg" => clienttranslate('${player_name} puts an arrowhead on his book')];
        $game->sqlWrapper->setFeathers($this->playerId, $feathers + 1, $notif);
        break;
      case Artifact::Twinfaced_Oracle:
        $game->drawCard($this->playerId, false);
        $game->drawCard($this->playerId, true);
        break;
      case Artifact::Ritual_Incense:
        $exileForGoldAssistant = $fromHand && (intval($arg) > 0);
        $game->drawCard($this->playerId, false);
        $game->setGameStateValue("art-active", $artifact->value);
        $game->setGameStateValue("art-active-assistant-gold", $exileForGoldAssistant ? 1 : 0);
        $game->setGameStateValue("art-active-assistant-players", 0);
        if ($exileForGoldAssistant) {
          $game->exile($this->activeCard);
        }
        $game->gamestate->nextstate("activateAss");
        break;
      case Artifact::Stones_of_Mourning:
      case Artifact::Coins_of_Mourning:
      case Artifact::Beads_of_Mourning:
        $notifs =[["msg" => clienttranslate('${player_name} gains a fear in their hand')]];
        $game->sqlWrapper->createCards([Basic::Fear], $this->playerId, 'hand', $notifs);
        $handFearCards = count($game->filterFearCards($game->sqlWrapper->getCards($this->playerId, 'hand')));
        $playFearCards = count($game->filterFearCards($game->sqlWrapper->getCards($this->playerId, 'play')));
        $game->notifyAllPlayers("playerFearsRevealed", clienttranslate('${player_name} has ${hand} fear cards in their hand, and ${play} fear cards in their play area'),
          array(
            "player_name" => $game->getActivePlayerName(),
            "hand" => $handFearCards,
            "play" => $playFearCards
          )
        );
        $amt = min(3, $handFearCards + $playFearCards);
        if ($artifact == Artifact::Stones_of_Mourning) {
          $this->gainCardResource("tablet", $amt);
        }
        if ($artifact == Artifact::Coins_of_Mourning) {
          $this->gainCardResource("coins", $amt);
        }
        if ($artifact == Artifact::Beads_of_Mourning) {
          $choices = JSON_DECODE($arg);
          if (count($choices) != $amt) {
            throw new BgaUserException("Invalid upgrade count");
          }
          foreach ($choices as $choice) {
            $game->upgrade($choice, true);
          }
        }
        break;
      case Artifact::Lesser_Tribute_Altar:
        $game->drawCard($this->playerId, true);
        break;
      case Artifact::Greater_Tribute_Altar:
        $this->gainCardResource("arrowhead", 1);
        break;
      case Artifact::Grand_Tribute_Altar:
        $this->gainCardResource("jewel", 1);
        break;
      case Artifact::Footprints_of_Artan:
        $this->gainCardResource(CAR, 2);
        $game->sqlWrapper->setExtraAction();
        break;
      case Artifact::Fins_of_Telkal:
        $this->gainCardResource(SHIP, 2);
        $game->sqlWrapper->setExtraAction();
        break;
      case Artifact::Wings_of_AraAnu:
        $this->gainCardResource(PLANE, 2);
        $game->sqlWrapper->setExtraAction();
        break;
      case Artifact::Ominous_Chalice:
        $choices = JSON_DECODE($arg);
        $this->gainCardResource("coins", 1);
        $game->upgrade($choices[0], true);
        break;
      case Artifact::Ominous_Medaillon:
        $args = JSON_DECODE($arg, true);
        $payment = isset($args["payment"]) ? $args["payment"] : [];
        $game->setGameStateValue("discount-coins", 9999);
        $card = $game->sqlWrapper->getCardFromId($args["cardId"]);
        if ($card["position"] != "supply" || $card["info"]->type() != "item") {
          throw new BgaUserException(clienttranslate("You must select an item from the supply"));
        }
        $game->buyCard($args["cardId"], $payment, false, false, ["type" => "card", "id" => $this->activeCard], false);
        $game->resetDiscount();
        break;
      case Artifact::Ominous_Warpaint:
        $sites = JSON_DECODE($arg);
        $game->freeOvercome($sites[0]);
        break;
      case Artifact::The_Golden_Wing:
        $this->gainCardResource("coins", 3);
        $game->sqlWrapper->setPlayerEffects($this->playerId, Effect::The_Golden_Wing);
        break;
    }

    if (count($resolvingSteps) > 0) {
      $resolver->init("checkExtraAction", $resolvingSteps);
      $game->gamestate->nextState("resolving");
    }
    else if( $artifact == Artifact::War_Mask ||
        $artifact == Artifact::Treasure_Chest ||
        $artifact == Artifact::Ritual_Dagger ||
        $artifact == Artifact::Mortar ||
        $artifact == Artifact::Serpents_Gold ||
        $artifact == Artifact::Serpent_Idol ||
        $artifact == Artifact::Monkey_Medallion ||
        $artifact == Artifact::Guardians_Ocarina ||
        $artifact == Artifact::War_Club ||
        $artifact == Artifact::Hunting_Arrows ||
        $artifact == Artifact::Decorated_Horn ||
        $artifact == Artifact::Stone_Jar ||
        $artifact == Artifact::Ceremonial_Rattle ||
        $artifact == Artifact::Sacred_Drum ||
        $artifact == Artifact::Stone_Key ||
        $artifact == Artifact::Runes_of_the_Dead ||
        $artifact == Artifact::Charmers_Flute && $choice->assistant ||
        $artifact == Artifact::Ruby_Pedestal ||
        $artifact == Artifact::Totem_of_Trade ||
        $artifact == Artifact::Untainted_Ruby ||
        $artifact == Artifact::Sunstone_Amulet ||
        $artifact == Artifact::Cursed_Runes ||
        $artifact == Artifact::Guardians_Maw ||
        $artifact == Artifact::Sistrum ||
        $artifact == Artifact::Runechime ||
        $artifact == Artifact::Obsedian_Feathers ||
        $artifact == Artifact::Twinfaced_Oracle ||
        $artifact == Artifact::Stones_of_Mourning ||
        $artifact == Artifact::Coins_of_Mourning ||
        $artifact == Artifact::Beads_of_Mourning ||
        $artifact == Artifact::Lesser_Tribute_Altar ||
        $artifact == Artifact::Greater_Tribute_Altar ||
        $artifact == Artifact::Grand_Tribute_Altar ||
        $artifact == Artifact::Footprints_of_Artan ||
        $artifact == Artifact::Fins_of_Telkal ||
        $artifact == Artifact::Wings_of_AraAnu ||
        $artifact == Artifact::Ominous_Chalice ||
        $artifact == Artifact::Ominous_Medaillon ||
        $artifact == Artifact::Ominous_Warpaint ||
        $artifact == Artifact::The_Golden_Wing ) {
      $game->artDone();
    }
    else {
      $game->setGameStateValue("art-active", $artifact->value);
    }
  }
  function itemEffect($item, $arg) {
    $game = $this->game;
    if ($game->gameData->cardExileItself($item)) {
      $game->exile($this->activeCard);
    }
    switch($item) {
      case Item::Sea_Turtle:
        $this->gainCardResource("card", 1);
        $game->setGameStateValue("discount-ship", 1);
        $game->gamestate->nextState("mayTravel");
        break;
      case Item::Ostrich:
        $this->gainCardResource("card", 1);
        $game->setGameStateValue("discount-car", 1);
        $game->gamestate->nextState("mayTravel");
        break;
      case Item::Pack_Donkey:
        $this->gainCardResource("card", 2);
        break;
      case Item::Horse:
        $this->gainCardResource("card", 1);
        $this->gainCardResource("coins", 1);
        $this->gainCardResource("compass", 1);
        break;
      case Item::Steam_Boat:
        $this->gainCardResource("compass", 2);
        break;
      case Item::Automobile:
        $this->gainCardResource("compass", 2);
        break;
      case Item::Sturdy_Boots:
        $this->gainCardResource("compass", 1);
        $game->setGameStateValue("discount-boot", 2);
        $game->gamestate->nextState("mayTravel");
        break;
      case Item::Gold_Pan:
        $this->gainCardResource("coins", 2);
        break;
      case Item::Trowel:
        $this->gainCardResource("compass", -1);
        $this->gainCardResource("jewel", 1);
        break;
      case Item::Pickaxe:
        $this->gainCardResource("compass", -1);
        $this->gainCardResource("tablet", 1);
        $this->gainCardResource("arrowhead", 1);
        break;
      case Item::Hot_Air_Balloon:
        $game->setGameStateValue("discount-compass", 3);
        $game->setGameStateValue("discount-plane", 1);
        $game->gamestate->nextState("mayTravel");
        // reset dis
        break;
      case Item::Aeroplane:
        $game->setGameStateValue("discount-compass", 2);
        $game->setGameStateValue("discount-plane", 1);
        $game->gamestate->nextState("mayTravel");
        // reset dis
        break;
      case Item::Journal:
        $game->research($arg, true, "book");
        break;
      case Item::Parrot:
        $game->discardCard($arg);
        $this->gainCardResource("jewel", 1);
        break;
      case Item::Watch:
        if ($arg == "pass") {
          $this->gainCardResource("coins", 3);
          $game->pass();
          return;
        }
        else {
          $this->gainCardResource("coins", 2);
        }
        break;
      case Item::Army_Knife:
        $options = JSON_DECODE($arg);
        if(count($options) != 2 ) {
          throw new BgaUserException(clienttranslate("You must select 2 options"));
        }
        if ($options[0] == $options[1] || (intval($options[0]) && intval($options[1]))) {
          throw new BgaUserException(clienttranslate("The options must be different"));
        }
        foreach ($options as $option) {
          switch($option) {
            case "compass": case "coins": case "tablet":
              $this->gainCardResource($option, 1);
              break;
            default:
              $game->exile($option);
          }
        }
        break;
      case Item::Binoculars:
        $sites = JSON_DECODE($arg);
        $site = $game->sqlWrapper->getSite($sites[0]);
        if (!$game->checkSiteSize($site, ["small"])) {
          throw new BgaUserException(clienttranslate("That is not a small discovered site"));
        }
        $game->siteEffect("small", $site["location_num"]);
        break;
      case Item::Tent:
        $sites = JSON_DECODE($arg);
        $site = $game->sqlWrapper->getSite($sites[0]);
        if (!$game->isOccupied($site, $this->playerId)) {
          throw new BgaUserException(clienttranslate("You must have an archaeologist on the site"));
        }
        if ($game->checkSiteSize($site, ["big"])) {
          $this->gainCardResource("compass", -2);
        }
        $game->siteEffect($site["size"], $site["location_num"]);
        break;
      case Item::Fishing_Rod:
        $newCard = $game->revealCard("item");
        $game->setGameStateValue("discount-coins", 3);
        $game->gamestate->nextState("buyItem");
        break;
      case Item::Precision_Compass:
        $newCard = $game->revealCard("art");
        $game->setGameStateValue("discount-compass", 3);
        $game->gamestate->nextState("buyArt");
        break;
      case Item::Bow_and_Arrows:
        $numGuards = count($game->sqlWrapper->getBoons($this->playerId, true)) + count($game->sqlWrapper->getBoons($this->playerId, false));
        $sites = $game->sqlWrapper->getAllSites();
        foreach ($sites as $site) {
          if ($site["threat"] && $game->isOccupied($site, $this->playerId)) {
            $numGuards++;
          }
        }
        $this->gainCardResource("compass", min(3, $numGuards));
        break;
      case Item::Carrier_Pigeon:
        $this->gainCardResource("tablet", 2);
        break;
      case Item::Whip:
        $args = JSON_DECODE($arg, true);
        $payment = isset($args["payment"]) ? $args["payment"] : [];
        $game->setGameStateValue("discount-compass", 4);
        $card = $game->sqlWrapper->getCardFromId($args["cardId"]);
        if ($card["position"] != "supply" || $card["info"]->type() != "art") {
          throw new BgaUserException(clienttranslate("You must select an artifact from the supply"));
        }
        $game->buyCard($args["cardId"], $payment, false, false, ["type" => "card", "id" => $this->activeCard], false);
        break;
      case Item::Rough_Map:
        $this->gainCardResource("compass", 3);
        break;
      case Item::Airdrop:
        $args = JSON_DECODE($arg, true);
        $payment = isset($args["payment"]) ? $args["payment"] : [];
        $game->setGameStateValue("discount-coins", 999);
        $card = $game->sqlWrapper->getCardFromId($args["cardId"]);
        if ($card["position"] != "supply" || $card["info"]->type() != "item") {
          throw new BgaUserException(clienttranslate("You must select an item from the supply"));
        }
        $game->buyCard($args["cardId"], $payment, true, false, ["type" => "card", "id" => $this->activeCard], false);
        $this->gainCardResource("card", 1);
        break;
      case Item::Flask:
        $this->gainCardResource("card", 3);
        break;
      case Item::Machete:
        $game->exile($arg);
        $this->gainCardResource("compass", 2);
        break;
      case Item::Torch:
        $game->exile($arg);
        $this->gainCardResource("tablet", 1);
        break;
      case Item::Large_Backpack:
        $this->gainCardResource("coins", 1);
        $game->drawCard($this->playerId, true);
        break;
      case Item::Rope:
        $game->discardCard($arg);
        $this->gainCardResource("card", 2);
        break;
      case Item::Revolver:
        $sites = JSON_DECODE($arg);
        $this->gainCardResource("compass", -1);
        $game->freeOvercome($sites[0]);
        break;
      case Item::Hat:
        $this->gainCardResource("compass", 1);
        $this->gainCardResource("coins", 1);
        break;
      case Item::Bear_Trap:
        $sites = JSON_DECODE($arg);
        $guards = $game->availableGuardians($sites[0], true);
        switch (count($guards)) {
          case 0: throw new BgaUserException(clienttranslate("Select a valid guardian"));
          case 1: $game->overcomeGuard($guards[0], "", true); break;
          default: throw new BgaUserException(clienttranslate("Incorrect number of guards found"));
          break;
        }
        break;
      case Item::Grappling_Hook:
        $game->discardCard($arg);
        $this->gainCardResource("card", 1);
        $game->gamestate->nextState("cardExile");
        break;
      case Item::Lantern:
        $sites = JSON_DECODE($arg);
        $site = $game->sqlWrapper->getSite($sites[0]);
        if (!$game->checkSiteSize($site, ["basic"])) {
          throw new BgaUserException(clienttranslate("That is not a basecamp site"));
        }
        $game->siteEffect("basic", $site["location_num"]);
        break;
      case Item::Dog:
      case Item::Kitten:
      case Item::Puppy:
        $sites = JSON_DECODE($arg);
        $site = $game->sqlWrapper->getSite($sites[0]);
        $checkOccupied = ($item == Item::Kitten);
        if ($checkOccupied && $game->isUnoccupied($site)) {
          throw new BgaUserException(clienttranslate("That is not an occupied basecamp site"));
        }
        if (!$checkOccupied && !$game->isUnoccupied($site)) {
          throw new BgaUserException(clienttranslate("That is not an unoccupied basecamp site"));
        }
        if (!$game->checkSiteSize($site, ["basic"])) {
          throw new BgaUserException(clienttranslate("That is not a basecamp site"));
        }
        if ($item == Item::Dog) {
          $this->gainCardResource("compass", 1);
        }
        $game->siteEffect("basic", $site["location_num"]);
        break;
      case Item::Brush:
        $playerResources = $game->sqlWrapper->getPlayerResources($this->playerId);
        $idols = $playerResources["idol"] + 4 - $playerResources["idol_slot"];
        $this->gainCardResource("compass", min($idols, 3));
        break;
      case Item::Axe:
        $game->exile($arg);
        $this->gainCardResource("compass", 1);
        break;
      case Item::Chronometer:
        if ($arg == "pass") {
          $this->gainCardResource("compass", 3);
          $game->pass();
        }
        else {
          $this->gainCardResource("coins", 1);
          $this->gainCardResource("compass", 1);
        }
        break;
      case Item::Theodolite:
        $this->gainCardResource("coins", 1);
        $this->gainCardResource("compass", 2 - $game->freeWorkerAmt($this->playerId)); 
        break;
      case Item::Motorboat:
        $this->gainCardResource(SHIP, 1);
        $this->gainCardResource("compass", 1);
        break;
      case Item::Buggy:
        $this->gainCardResource(CAR, 1);
        $this->gainCardResource("compass", 1);
        break;
      case Item::Glider:
        $this->gainCardResource(PLANE, 1);
        $this->gainCardResource("compass", 1);
        break;
      case Item::Digging_Knife:
        $this->gainCardResource("arrowhead", 1);
        break;
      case Item::Metal_Detector:
        $args = JSON_DECODE($arg, true);
        if (isset($args["coins"])) {
          $this->gainCardResource("coins", 3);
        }
        else if(isset($args["cardId"])) {
          $payment = isset($args["payment"]) ? $args["payment"] : [];
          $game->setGameStateValue("discount-compass", 2);
          $card = $game->sqlWrapper->getCardFromId($args["cardId"]);
          if ($card["position"] != "supply" || $card["info"]->type() != "art") {
            throw new BgaUserException(clienttranslate("You must select an artifact from the supply"));
          }
          $game->buyCard($args["cardId"], $payment, false, false, ["type" => "card", "id" => $this->activeCard], false);
        }
        break;
      case Item::Hammer:
        $game->exile($arg);
        $this->gainCardResource("coins", 1);
        break;
      case Item::Surveyors_Set:
        $game->setGameStateValue("discount-compass", 2);
        $game->gamestate->nextState("mayTravel");
        break;
      case Item::Stew_Pot:
        //Dirty hack, so that Stew pot follow same path that Coconut
        $game->setGameStateValue("art-active-assistant-gold", 1);
        $game->setGameStateValue("art-active-assistant-players", 1);
        $game->gamestate->nextState("playArt");
        $game->gamestate->nextstate("activateAss");
        break;
      case Item::Shipping_Crate:
        $args = JSON_DECODE($arg, true);
        $payment = isset($args["payment"]) ? $args["payment"] : [];
        $game->setGameStateValue("discount-coins", 2);
        $card = $game->sqlWrapper->getCardFromId($args["cardId"]);
        if ($card["position"] != "supply" || $card["info"]->type() != "item") {
          throw new BgaUserException(clienttranslate("You must select an item from the supply"));
        }
        $game->buyCard($args["cardId"], $payment, false, false, ["type" => "card", "id" => $this->activeCard], false);
        $game->drawCard($this->playerId, true);
        break;
      case Item::Calendar:
        $round = $game->getGameStateValue("round");
        if ($round == 1) {
          $this->gainCardResource("coins", 1);
          $game->exile($arg);
        }
        else if ($round == 2) {
          $this->gainCardResource("compass", 1);
          $game->exile($arg);
        }
        else if ($round == 3) {
          $this->gainCardResource("compass", 1);
          $this->gainCardResource("tablet", 1);
        }
        else if ($round == 4) {
          $this->gainCardResource("card", 1);
          $this->gainCardResource("tablet", 1);
        }
        else if ($round == 5) {
          $this->gainCardResource("card", 1);
          $args = JSON_DECODE($arg);
          if ($args->use) {
            $game->gainGuardBack($args->num, $this->playerId);
          }
        }
        break;
      case Item::Rope_Ladder:
        $sites = JSON_DECODE($arg);
        $siteId = $sites[0];
        $allowedRows = [];
        $allSites = $game->sqlWrapper->getAllSites();
        foreach ($allSites as $position => $site) {
          foreach($site["slots"] as $playerMeeple) {
            if ($playerMeeple == $this->playerId) {
              $row = $game->siteRow($position);
              if ($row < 3) {
                $allowedRows[$row + 1] = 1;
              }
            }
          }
        }
        $rowArg = $game->siteRow($siteId);
        $siteArg = $allSites[$siteId];
        if (!$siteArg["discovered"] || !isset($allowedRows[$rowArg])) {
          throw new BgaUserException(clienttranslate("That is not a site in a row above your archelogist"));
        }
        $game->siteEffect($siteArg["size"], $siteArg["location_num"]);
        if ($siteArg["size"] == "big") {
          $this->gainCardResource("fear", 2);
        }
        break;
      case Item::Crossbow:
        $bonuses = JSON_DECODE($arg);
        $numGuards = count($game->sqlWrapper->getBoons($this->playerId, true)) + count($game->sqlWrapper->getBoons($this->playerId, false));
        $sites = $game->sqlWrapper->getAllSites();
        foreach ($sites as $site) {
          if ($site["threat"] && $game->isOccupied($site, $this->playerId)) {
            $numGuards++;
          }
        }
        $numBonus = min(3, $numGuards);
        if ($bonuses->compass + count($bonuses->exile) != $numBonus) {
          throw new BgaUserException(clienttranslate("Invalid number of bonus"));
        }
        $this->gainCardResource("compass", $bonuses->compass);
        foreach ($bonuses->exile as $cardId) {
          $game->exile($cardId);
        }
        break;
      case Item::Stone_Rubbing:
        $this->gainCardResource("compass", 1);
        $this->gainCardResource("tablet", 1);
        break;
      case Item::Plaster_Casting:
        $this->gainCardResource("compass", 1);
        $this->gainCardResource("tablet", 1);
        $game->sqlWrapper->setPlayerEffects($this->playerId, Effect::Plaster_Casting);
        break;
      case Item::Thermometer:
        $options = JSON_DECODE($arg);
        if (isset($options->card)) {
          $this->gainCardResource("card", 1);
        }
        else {
          $numCardsInPlay = count($game->sqlWrapper->getCards($this->playerId, 'play'));
          if ($numCardsInPlay < 3 || ($options->compass == 2 && $numCardsInPlay < 8)) {
            throw new BgaUserException(clienttranslate("You do not have enough cards in your play area"));
          }
          if ($options->compass != 1 && $options->compass != 2) {
            throw new BgaUserException(clienttranslate("Invalid compass choice"));
          }
          $this->gainCardResource("compass", $options->compass);
          $game->upgrade($options->upgrade, true);
        }
        break;
      case Item::Llama:
        $options = JSON_DECODE($arg);
        $this->gainCardResource("coins", 1);
        $this->gainCardResource("card", 1);
        $game->upgrade($options[0], true);
        break;
      case Item::Fancy_Tea_Set:
        if (!$arg) {
          break;
        }
        $assistant = $game->sqlWrapper->getAssistantFromNum($arg);
        if($assistant['in_hand'] != $this->playerId) {
          throw new BgaUserException(clienttranslate("Nothing to do with that assistant right now"));
        }
        $game->refreshAssistant($arg);
        break;
      case Item::Idol_Research:
        $game->idolSlotEffect($arg, $this->playerId, array("component" => "card", "arg" => $this->activeCard));
        break;
      default:
        throw new BgaUserException("cannot use item ".$item->value());
    }
    if ($game->gameData->cardAction($item) == "main") {
      $game->gamestate->nextState("main_action_done");
    }
  }
  function basicEffect($basic) {
    switch($basic) {
      case Basic::Funding_Car:
      case Basic::Funding_Ship:
        $this->gainCardResource("coins", 1);
        break;
      case Basic::Explore_Car:
      case Basic::Explore_Ship:
        $this->gainCardResource("compass", 1);
        break;
      case Basic::Fear:
        throw new BgaUserException(clienttranslate("Fear cannot be played"));
        break;
      default:
        throw new BgaUserException("Invalid Basic typr");
    }
  }
}
?>