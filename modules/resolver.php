<?php

class Resolver {
  function __construct ($game) {
    $this->game = $game;
    $this->full = $game->globals->get("resolvingStack");
    if (is_null($this->stack)) {
      $this->full = (object) ["stack" => [[]], "finalState" => NULL];
    }
    $this->stack = $this->full->stack;
    $this->finalState = $this->full->finalState;
  }

  function addStep($step) {
    $layer = &end($this->stack);
    array_push($layer, $step);
  }

  function hasSteps() {
    return count(end($this->stack) > 0);
  }

  function run($finalState) {
    $this->finalState = $finalState;
    $this->game->gamestate->nextState("resolving");
  }

  function returnAsk($returnValue) {
    
  }

  function __destruct() {
    $this->full = (object) ["stack" => $this->stack, "finalState" => $this->finalState];
    $this->game->globals->set("resolvingStack", $this->full);
  }
}

?>