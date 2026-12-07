<?php

enum ResolverType {
  case UpgradeResource;
  case GainResource;
}

class Resolver {
  function __construct ($game) {
    $this->game = $game;
    $this->full = $game->globals->get("resolvingStack");
    if (is_null($this->full)) {
      $this->stack = NULL;
      $this->finalState = NULL;
    }
    else {
      $this->stack = $full->stack;
      $this->finalState = $full->finalState;
    }
  }

  function init($finalState, $steps) {
    $this->finalState = $finalState;
    $this->stack = [$steps];
  }

  function run() {
    if (is_null($this->full->stack)) {
      throw new BgaUserException("Run Resolver with unitialized stack");
    }
    $nextState = $this->processSteps();
    if (is_null($nextState)) {
      return $this->finalState;
    }
    else {
      return $nextState;
    }
  }

  private function processSteps() {
    $layer = &end($this->full->stack);
    foreach ($layer as $i => $step) {
      if (isset($step->processed)) {
        switch ($step->type) {
          case ResolverType::UpgradeResource:
            if (isset($step->args["upgrade"])) {
              $this->game->upgrade($step->args->upgrade, true);
            }
            else {
              return "upgradeResource";
            }
            break;
          case ResolverType::GainResource:
            $this->game->gainResource($step->args["res"], $this->game->getActivePlayerId(), $step->args["amt"], $step->args["origin"]);
            break;
        }
        $layer[$i]->processed = true;
      }
    }
    return NULL;
  }

  function returnAsk($arg, $value) {
    $layer = &end($this->full->stack);
    foreach ($layer as $i => $step) {
      if (!isset($step->processed)) {
        $step->args[$arg] = $value;
        break;
      }
    }
  }

  function __destruct() {
    if (is_null($this->stack)) {
      $this->game->globals->set("resolvingStack", NULL);
    }
    else {
      $this->game->globals->set("resolvingStack", (object) ["stack" => $this->stack, "finalState" => $this->finalState]);
    }
  }
}

?>