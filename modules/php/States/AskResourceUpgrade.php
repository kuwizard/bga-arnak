<?php
declare(strict_types=1);

namespace Bga\Games\arnak\States;

use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\GameFramework\States\PossibleAction;
use arnak;

class AskResourceUpgrade extends GameState
{
  function __construct (protected arnak $game) {
    parent::__construct($game,
      id: ASK_RESOURCE_UPGRADE,
      type: StateType::ACTIVE_PLAYER,
      description: clienttranslate('${actplayer} may upgrade'),
      descriptionMyTurn: clienttranslate('${you} may upgrade'),
      transitions: ["resolving" => RESOLVING]
    );
    $this->game = $game;
  }

  #[PossibleAction]
  public function actUpgradeResource(int $upgradeType) {
    $this->game->dump("Possible","lalalala");
    $this->game->resolver->returnAsk("upgrade", $upgradeType);
    $this->game->gamestate->nextState("resolving");
  }

  function zombie(int $playerNo): string {
    return actUpgradeResource(0);
  }
}

