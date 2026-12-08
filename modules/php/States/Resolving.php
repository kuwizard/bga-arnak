<?php
declare(strict_types=1);

namespace Bga\Games\arnak\States;

use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\GameFramework\States\PossibleAction;
use arnak;

class Resolving extends GameState
{
  function __construct (protected arnak $game) {
    parent::__construct($game,
      id: RESOLVING,
      type: StateType::GAME,
      transitions: [
        "upgradeResource" => ASK_RESOURCE_UPGRADE,
        "checkExtraAction" => CHECK_EXTRA_ACTION
      ]
    );
    $this->game = $game;
  }

  function onEnteringState(int $activePlayerId) {
    $nextState = $this->game->resolver->run();
    $this->game->gamestate->nextState($nextState);
  }
}