<?php
declare(strict_types=1);

namespace Bga\Games\arnak\States;

use Bga\GameFramework\StateType;
use Bga\GameFramework\States\GameState;
use Bga\GameFramework\States\PossibleAction;
use arnak;

class CheckExtraAction extends GameState
{
  function __construct (protected arnak $game) {
    parent::__construct($game,
      id: CHECK_EXTRA_ACTION,
      type: StateType::GAME,
      transitions: ["afterMain" => AFTER_MAIN, "extraAction" => SELECT_ACTION]
    );
    $this->game = $game;
  }

  function onEnteringState(int $activePlayerId) {
    if ($this->game->sqlWrapper->extraAction()) {
      $this->game->refillCards();
      $this->game->sqlWrapper->unsetExtraAction();
      $this->game->gamestate->nextState("extraAction");
    }
    else {
      $this->game->gamestate->nextState("afterMain");
    }
  }
}