<?php

enum ResolverType {
  case UpgradeResource;
  case GainResource;
}

class Resolver {
  function __construct ($game) {
    $this->game = $game;
    $full = $game->globals->get("resolvingStack");
    if (is_null($full)) {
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
    if (is_null($this->stack)) {
      throw new BgaUserException("Run Resolver with unitialized stack");
    }
    $nextState = $this->processSteps();
    $this->game->dump("NEXT", $nextState);
    if (is_null($nextState)) {
      return $this->finalState;
    }
    else {
      return $nextState;
    }
  }

  private function processSteps() {
    $layer = &$this->stack[count($this->stack) - 1];
    $this->game->dump("LAYER", $layer);
    foreach ($layer as $i => $step) {
      if (!isset($step->processed)) {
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
    $layer = &$this->stack[count($this->stack) - 1];
    foreach ($layer as $i => $step) {
      if (!isset($step->processed)) {
        $step->args[$arg] = $value;
        break;
      }
    }
  }

  function __destruct() {
    $this->game->dump("DESTRUCT", $this->stack);
    if (is_null($this->stack)) {
      $this->game->globals->set("resolvingStack", NULL);
      $this->game->dump("LA",$this->stack);
    }
    else {
      $this->game->globals->set("resolvingStack", (object) ["stack" => $this->stack, "finalState" => $this->finalState]);
      $this->game->dump("LA2", $this->stack);
    }
    $this->game->dump("DESTRUCT2", $this->game->globals->get("resolvingStack"));
  }
}

?>