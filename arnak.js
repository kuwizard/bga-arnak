/**
 *------
 * BGA framework: © Gregory Isabelli <gisabelli@boardgamearena.com> & Emmanuel Colin <ecolin@boardgamearena.com>
 * arnak implementation : © <Adam Spanel> <adam.spanel@seznam.cz>
 *
 * This code has been produced on the BGA studio platform for use on http://boardgamearena.com.
 * See http://en.boardgamearena.com/#!doc/Studio for more information.
 * -----
 *
 * arnak.js
 *
 * arnak user interface script
 *
 * In this file, you are describing the logic of your user interface, in Javascript language.
 *
 */

define([
  "dojo","dojo/_base/declare",
  "ebg/core/gamegui",
  "ebg/counter",
  g_gamethemeurl + "modules/tooltips.js",
  g_gamethemeurl + "modules/card_place.js",
  g_gamethemeurl + "modules/state_args.js"
],
function (dojo, declare) {
  return declare("bgagame.arnak", ebg.core.gamegui, {
    constructor: function(){

      // Here, you can init the global variables of your user interface
      // Example:
      // this.myGlobalValue = 0;
      this.bga.userPreferences.onChange = (pref_id, pref_value) => this.preferenceChanged(pref_id, pref_value);

    },
    fsr(log, args) {
      return this.format_string_recursive(log, args);
    },

    /*
      setup:

      This method must set up the game user interface according to current game situation specified
      in parameters.

      The method is called each time the game interface is displayed to a player, ie:
      _ when the game starts
      _ when a player refreshes the game page (F5)

      "gamedatas" argument contains all datas retrieved by your "getAllDatas" PHP method.
    */
    siteBoxes: [
      {x: 2, y: 74.5, w: 11.7, h: 9.5, size: "basic"},
      {x: 15, y: 72.7, w: 11.7, h: 9.5, size: "basic"},
      {x: 28, y: 71.3, w: 11.7, h: 9.5, size: "basic"},
      {x: 41.1, y: 72.7, w: 11.7, h: 9.5, size: "basic"},
      {x: 54.1, y: 74.5, w: 11.7, h: 9.5, size: "basic"},

      {x: 3, y: 57.2, w: 12.5, h: 10, size: "small"},
      {x: 19.7, y: 53.8, w: 12.5, h: 10, size: "small"},
      {x: 36.3, y: 56, w: 12.5, h: 10, size: "small"},
      {x: 52.3, y: 56.6, w: 12.5, h: 10, size: "small"},

      {x: 2.5, y: 40.4, w: 12.5, h: 10, size: "small"},
      {x: 19.1, y: 39.2, w: 12.5, h: 10, size: "small"},
      {x: 35.1, y: 41.6, w: 12.5, h: 10, size: "small"},
      {x: 52.8, y: 41.8, w: 12.5, h: 10, size: "small"},

      {x: 1.6, y: 22.4, w: 14.9, h: 10.8, size: "big"},
      {x: 18.1, y: 21.4, w: 14.9, h: 10.8, size: "big"},
      {x: 34.8, y: 19.6, w: 14.9, h: 10.8, size: "big"},
      {x: 51.1, y: 22.6, w: 14.9, h: 10.8, size: "big"},

    ],
    researchBoxes: [[
      {x: 67, y: 87.5, w: 33, h: 3},
      {x: 68, y: 79.7, w: 14, h: 5.5},
      {x: 83.5, y: 79.7, w: 10.5, h: 5.5},
      {x: 67.5, y: 72.7, w: 10.1, h: 5.6},
      {x: 78.5, y: 72.5, w: 15.7, h: 5.6},

      {x: 67.2, y: 64.7, w: 27.1, h: 5.6},
      {x: 67.7, y: 57.9, w: 8, h: 5.2},
      {x: 77.3, y: 57.9, w: 8, h: 5.2},
      {x: 86.6, y: 57.9, w: 8, h: 5.2},
      {x: 67.2, y: 51.0, w: 27.1, h: 5.3},

      {x: 68, y: 44.2, w: 10.2, h: 5.3},
      {x: 80, y: 44.2, w: 14.2, h: 5.3},
      {x: 68, y: 37.7, w: 15.2, h: 5.3},
      {x: 85, y: 37.7, w: 9.2, h: 5.3},
      {x: 68, y: 31.7, w: 31.6, h: 4},

      ]
      ,
      [
      {x: 67, y: 87.5, w: 33, h: 3},
      {x: 68, y: 80.7, w: 12, h: 4.5},
      {x: 81.5, y: 80.7, w: 12.5, h: 4.5},
      {x: 67.5, y: 73.7, w: 8.1, h: 4.6},
      {x: 76.8, y: 73.7, w: 8.1, h: 4.6},

      {x: 86.2, y: 73.7, w: 8.1, h: 4.6},
      {x: 67.2, y: 66.7, w: 13, h: 4.6},
      {x: 81.5, y: 66.7, w: 12.5, h: 4.6},
      {x: 67.5, y: 58.4, w: 26.5, h: 6},
      {x: 67.5, y: 51.7, w: 14.5, h: 5},

      {x: 83.5, y: 51.7, w: 10.5, h: 5},
      {x: 67.5, y: 44.7, w: 8.5, h: 5},
      {x: 77.5, y: 44.7, w: 16.5, h: 5},
      {x: 67.5, y: 37.7, w: 26.5, h: 5},
      {x: 67.5, y: 32.2, w: 26.5, h: 4},
      ]
    ],
    setup: function( gamedatas )
    {
      window.close = function() {};  // I am so sorry...
      this.undoable = true;
      dojo.destroy(dojo.byId("aidbutton"));
      var aidButton = dojo.create("a", {class: "action-button bgabutton bgabutton_blue", "id": "aidbutton"});
      aidButton.innerHTML = _("Toggle player aid");
      dojo.connect(aidButton, "click", this, "togglePlayerAid");

      dojo.place(aidButton, dojo.query("#maintitlebar_content > div")[0], "first");

      this.hands = {};
      this.plays = {};
      this.decks = {};
      this.idols = {};
      this.slotted = {};
      this.material = gamedatas.material;
      this.tooltips = new Tooltips(gamedatas.material, this.siteBoxes, this.researchBoxes, gamedatas.bird_temple);
      this.tooltipDelay = 700;
      this.templeTilePicker = this.createTempleTilesPicker();
      this.round = this.gamedatas.round;
      this.boonsBeingShown = {};

      this.itemSupply = CardPlace(Object.values(gamedatas.itemSupply));
      this.artSupply = CardPlace(Object.values(gamedatas.artSupply));
      this.itemDeck = CardCounter(this.gamedatas.itemDeck);
      this.artDeck = CardCounter(this.gamedatas.artDeck);
      this.itemExile = CardCounter(this.gamedatas.itemExile);
      this.artExile = CardCounter(this.gamedatas.artExile);
      this.remover = CardCounter(0);
      this.updateSupply();

      this.bga.images.dontPreloadImage(gamedatas.bird_temple ? 'board-back.jpg' : 'board-front.jpg');
      if (gamedatas.surprise_shipment)
        this.bga.images.preloadImages(['surprise_shipment/cards.jpg', 'surprise_shipment/sites.jpg']);

      var board = dojo.query(".arnak-board")[0];
      dojo.addClass(board, gamedatas.bird_temple ? "front" : "back");
      this.current_player_color = this.playerColor(this.player_id);
      dojo.addClass(dojo.query(".player-camp")[0], this.current_player_color + " camp-" + this.player_id);
      dojo.query(".player-area").addClass("area-" + this.player_id);
      // Setting up player boards
      for (var player_id in gamedatas.players) {
        if (player_id != this.player_id) {
          var newArea = this.campDiv(player_id);
          dojo.place(newArea, dojo.query(".arnak-wrap")[0]);
        }
      }
      for (var player_id in gamedatas.players) {
        var player = gamedatas.players[player_id];
        var color = this.playerColor(player_id);
        var glassDiv = dojo.create("div");
        dojo.addClass(glassDiv, "research-token research-glass " + this.playerColor(player_id));
        glassDiv.id = "research-glass-" + player_id;
        dojo.place(glassDiv, board);
        var bookDiv = dojo.create("div");
        dojo.addClass(bookDiv, "research-token research-book " + this.playerColor(player_id));
        bookDiv.id = "research-book-" + player_id;
        dojo.place(bookDiv, board);

        var handDiv = dojo.query(".camp-" + player_id)[0];
        this.plays[player_id] = CardPlace(Object.values(player.play));
        this.decks[player_id] = BackCardPlace(player.deck_amt);
        if (player_id == this.player_id) {
          this.hands[player_id] = CardPlace(Object.values(player.hand));
          this.earring = CardPlace(Object.values(player.earring));
          this.play = this.plays[player_id];
          this.hand = this.hands[player_id];
          this.deck = this.decks[player_id];
          this.keep = CardPlace(Object.values(player.keep));
        }
        else {
          this.hands[player_id] = CardCounter(player.hand_amt);
        }

        var x = -30;
        var y = -140;
        //var scaleRatio = 0.45;

        if (player_id != this.player_id) {
          var handAmtDiv = dojo.create("div", {class: "hand-amt"});
          handAmtDiv.innerHTML = this.fsr(_("${player_name} has ${n} cards in hand"), {
            'player_name' : "<span class='player-name'>" + player.name + " </span>",
            'n' : "<span class='hand-amt-num' id='hand-amt-" + player_id + "'>0</span>",
          });
          dojo.place(handAmtDiv, handDiv)
        }

        var playerBoard = this.bga.playerPanels.getElement(player_id);
        if (gamedatas.turn_based) {
          dojo.place(dojo.create("button", {class: "display-deck", id: "display-deck-" + player_id, "data-id": player_id, innerHTML: _("Display player's deck")}), playerBoard);
        }
        if (this.player_id == player_id) {
          dojo.place(dojo.create("button", {class: "display-discard", id: "display-discard", "data-id": player_id, innerHTML: _("Display discarded items")}), playerBoard);
        }
        var resWrap = dojo.create("div");
        var meepleWrap = dojo.create("div", {class: "counter-wrap meeple", id: "counter-" + player_id + "-meeple"});
        dojo.place(resWrap, playerBoard);
        dojo.addClass(resWrap, "res-wrap");

        for (var resName of this.counterResources().concat(["handsize", "guardian"])) {
          var counterWrap = dojo.create("div");
          var id = "counter-" + player_id + "-" + resName;
          counterWrap.id = id;
          dojo.addClass(counterWrap, "counter-wrap " + resName);
          var counterImage = dojo.create("div");
          dojo.addClass(counterImage, "counter icon " + resName + " " + color);
          var counterNumber = dojo.create("span");
          dojo.addClass(counterNumber, "counter-number-" + resName);
          dojo.place(counterNumber, counterWrap);
          dojo.place(counterImage, counterWrap);
          dojo.place(counterWrap, resWrap);

          this.addTooltipHtml(id, this.tooltips.resource(resName), this.tooltipDelay);
          this.updateResource(player_id, resName);
        }

        this.idols[player_id] = [];
        this.slotted[player_id] = [];
        this.updateIdols(player_id);

        var travelIconsWrap = dojo.create("div", {class: "travel-icons-wrap", id: "travel-icons"});
        dojo.place(travelIconsWrap, playerBoard);
        this.addTooltipHtml(travelIconsWrap.id, this.tooltips.spareTravelIcons(), this.tooltipDelay);
        this.updateTravelIcons(player_id);

        var effectsWrap = dojo.create("div", {class: "effects-wrap"});
        dojo.place(effectsWrap, playerBoard);
        this.updateEffects(player_id);

        var templeWrap = dojo.create("div", {class: "temple-wrap"});
        dojo.place(templeWrap, playerBoard);
        for (var color of ["gold", "silver", "bronze"]) {
          for (var i = 0; i < player["research"]["temple_" + color]; ++i) {
            var tileNum = this.templeTilePicker.pick(color);
            dojo.place(this.makeTempleTile(color, tileNum), templeWrap);
          }
        }

        dojo.place(meepleWrap, resWrap);
        this.addTooltipHtml("counter-" + player_id + "-meeple", this.tooltips.resource("meeple"), this.tooltipDelay);
        this.updatePlayerCards(player_id);

        if (this.player_id == player_id) {
          var layoutButtonWrap = dojo.create("div", {class: "layout-button-wrap", innerHTML: _("Layout:")});
          var button = dojo.create("button", {class: "layout-button layout-twoCol", innerHTML: "█ █"});
          dojo.connect(button, "click", this, "layoutTwocol");
          dojo.place(button, layoutButtonWrap);
          var button = dojo.create("button", {class: "layout-button layout-oneCol", innerHTML: "█"});
          dojo.connect(button, "click", this, "layoutOnecol");
          dojo.place(button, layoutButtonWrap);
          var button = dojo.create("button", {class: "layout-button layout-auto layout-selected", innerHTML: _("auto")});
          dojo.connect(button, "click", this, "layoutAuto");
          dojo.place(button, layoutButtonWrap);
          dojo.place(layoutButtonWrap, playerBoard);


          var cb = dojo.create("input", {type: "checkbox", class: "endturn-auto-button", id: "endturn-auto-button"});
          dojo.connect(cb, "click", this, "endturnAuto");
          dojo.place(cb, playerBoard);
          dojo.place(dojo.create("label", {innerHTML: _("End turn automatically after main action"), for: "endturn-auto-button"}), playerBoard);
        }

        if (gamedatas.start_player == player_id) {
          var clockDiv = dojo.create("div", {id: "start-player"});
          var clockInner = dojo.create("div")
          dojo.place(clockInner, clockDiv);
          dojo.place(clockDiv, playerBoard);
        }
        for (var i in player.assistants) {
          var assistant = player.assistants[i];
          var assDiv = this.assistantDiv(assistant.num, assistant.gold, assistant.ready);
          this.setAssistantPosition(assDiv, "camp" + i);
          dojo.place(assDiv, handDiv);
          dojo.connect(assDiv, "click", this, "assistantClick");
          this.addTooltipHtml(assDiv.id, this.tooltips.assistant(assistant.num, assistant.gold));
        }
        for (var idolBonus of ["jewel", "arrowhead", "tablet", "coins", "card"]) {
          var div = dojo.query(".idol-bonus.bonus-" + idolBonus, handDiv)[0];
          div.id = "idol-bonus-" + idolBonus + "-" + player_id;
          this.addTooltipHtml(div.id, this.tooltips.idolBonus(idolBonus), this.tooltipDelay);
        }
        dojo.place(dojo.create("div", {class: "used-boons-area"}), handDiv);
        this.boonsBeingShown[player_id] = undefined;
        this.updatePlayerGuards(player_id);
        this.playerPass(player_id, player.passed);
      }
      this.addTooltipHtml("arn-staff", this.tooltips.staffText(gamedatas.red_moon_staff), this.tooltipDelay);
      this.addTooltipHtml("start-player", "<h3>" + this.tooltips.startPlayer.header + "</h3><div>" + this.tooltips.startPlayer.text + "</div>", this.tooltipDelay);

      var siteMeeples = [];
      for (var i = 0; i < gamedatas.sites.length; i++) {
        var site = gamedatas.sites[i];
        for (var siteSlot = 0; siteSlot < site["slots"].length; siteSlot++) {
          var playerMeeple = site["slots"][siteSlot];
          if (playerMeeple) {
            siteMeeples.push({playerId: playerMeeple, site: i, slot: siteSlot});
          }
        }
      }
      this.makeMeeple(siteMeeples);

      //dojo.query(".hand.card, .play.card").connect("click", this, "handClick");
      dojo.addClass(dojo.query(".staff-parent")[0], "round" + this.round);
      dojo.addClass(dojo.query("#arn-staff")[0], gamedatas.red_moon_staff ? "red" : "blue");

      for (var locationId in gamedatas.sites)
        this.siteBoxes[locationId].numSlots = gamedatas.sites[locationId].slots.length;

      var id = 0;
      for (var b of this.siteBoxes) {
        var box = dojo.create("div");
        dojo.addClass(box, "site-box");
        dojo.place(box, board);

        dojo.style(box, "left", b.x + "%");
        dojo.style(box, "top", b.y + "%");
        dojo.style(box, "height", b.h + "%");
        dojo.style(box, "width", b.w + "%");

        box.dataset.id = id;
        box.id = "site-box-" + id;
        var site = gamedatas.sites[id];
        if (id < 5 && site.slots.length < 2) {
          var blockDiv = dojo.create("div");
          dojo.addClass(blockDiv, "blocking-tile");
          blockDiv.dataset.position = id;
          var p = this.workerPosition(id, 1);
          dojo.style(blockDiv, "left", (p.x + 2) + "px");
          dojo.style(blockDiv, "top", p.y + "px");
          dojo.place(blockDiv, board);
        }

        if (!site.discovered) {
          var idolDiv = dojo.create("div");
          dojo.addClass(idolDiv, "idol " + site.idol_bonus);
          idolDiv.dataset.bonus = site.idol_bonus;
          idolDiv.dataset.id = id;
          dojo.place(idolDiv, box);
          if (id >= 13) {
            var idolDiv = dojo.create("div");
            dojo.addClass(idolDiv, "idol back");
            idolDiv.dataset.id = id;
            dojo.place(idolDiv, box);
          }
        }
        ++id;
      }

      for (var stack in gamedatas.assistants) {
        var assistant = gamedatas.assistants[stack];
        if (assistant.deckHeight > 0) {
          var assDiv = this.assistantDiv(assistant.num, assistant.gold, assistant.ready);
          this.setAssistantPosition(assDiv, (stack == 4)?("special1"):("stack" + stack));
          dojo.place(assDiv, board);
          dojo.connect(assDiv, "click", this, "assistantClick");
          this.addTooltipHtml(assDiv.id, this.tooltips.assistant(assistant.num, assistant.gold, assistant.deckHeight));
        }
      }

      this.updateResearchTrack();

      gamedatas.research_bonus = Object.values(gamedatas.research_bonus);
      var researchBoxes = this.researchBoxes[gamedatas.bird_temple?0:1];
      for (var id in researchBoxes) {
        var b = researchBoxes[id];
        var box = dojo.create("div");
        dojo.addClass(box, "research-box");
        box.dataset.research_id = id;
        box.id = "research-box-" + id;
        dojo.place(box, board);

        dojo.style(box, "left", b.x + "%");
        dojo.style(box, "top", b.y + "%");
        dojo.style(box, "height", b.h + "%");
        dojo.style(box, "width", b.w + "%");
        var currSlotBonuses = gamedatas.research_bonus.filter(a => a.track_pos == id);
        for (var bonus of currSlotBonuses) {
          var bonusDiv = dojo.create("div");
          bonusDiv.dataset.id = bonus.id;
          bonusDiv.dataset.type = bonus.bonus_type;
          dojo.addClass(bonusDiv, "research-bonus reward-" + bonus.bonus_type);
          dojo.place(bonusDiv, box);
        }
        this.addTooltipHtml(box.id, this.tooltips.research(id, currSlotBonuses), this.tooltipDelay);
      }
      var y = 850;
      for (var step = 1; step <= 7; ++step) {
        for (var type of ["book", "glass"]) {
          var id = type + "-tooltip-" + step;
          var div = dojo.create("div", {class: 'research-bonus-tooltip', id: id});
          div.style.top = y + "px";
          dojo.place(div, board);
          this.addTooltipHtml(id, this.tooltips.researchBonus(type, step));

          if (type == "glass") {
            y -= 39;
          }
          else {
            y -= 34;
          }
        }
      }

      dojo.query(".research-box").connect("click", this, "researchClick");

      for (var templeTile of Object.values(gamedatas.temple_tile)) {
        if (templeTile.amt == "0") {
          continue;
        }
        var color = this.material.research.tiles[templeTile.id].color;
        var templeWrap = dojo.create("div", {class: "temple-tile-wrap tile-pos-" + templeTile.id});
        templeWrap.id = "temple-tile-wrap-" + templeTile.id;
        var tileNum = this.templeTilePicker.pick(color);
        var templeDiv = this.makeTempleTile(color, tileNum, templeTile.id);
        dojo.place(templeDiv, templeWrap);
        dojo.place(templeWrap, board);
        dojo.connect(templeWrap, "click", this, "templeClick");
      }
      this.updateTempleTooltips();

      for (var pos in gamedatas.sites) {
        var site = gamedatas.sites[pos];
        if (site.discovered)
          this.newSite(site.size, site.location_num, pos);
        if (site.threat)
          this.newGuard(pos, site.guardian_num);
      }
      this.updateSiteTooltips();

      dojo.query(".site-box").connect("click", this, "siteClick");
      dojo.query(`.camp-${this.player_id} .idol-bonus`).connect("click", this, "clickIdolBonus");
      dojo.query(`.camp-${this.player_id} .idol-highlight-box`).connect("click", this, "highlightIdol");
      dojo.query(".display-deck").connect("click", this, "displayDeck");
      dojo.query(".display-discard").connect("click", this, "displayDiscard");

      // Setup game notifications to handle (see "setupNotifications" method below)
      this.setupNotifications();
    },
    counterResources: function() {
      return ["coins", "compass", "tablet", "arrowhead", "jewel", "idol", "idol_slot"];
    },
    travelResources: function() {
      return ["boot", "ship", "car", "plane"];
    },
    highlightIdol: function() {
      dojo.query(`.camp-${this.player_id} .idol-bonus`).addClass("idol-highlight");
      setTimeout(() => {dojo.query(".idol-highlight").removeClass("idol-highlight");}, 500);
    },
    createTempleTilesPicker: function() {
      function randomize(n) {
        var arr = Array.from(Array(n).keys());
        arr[0] = n;
        for (var size = n; size >= 2; size--) {
          var x = Math.floor(Math.random() * size);
          var y = arr[size - 1];
          arr[size - 1] = arr[x];
          arr[x] = y;
        }
        return arr;
      }
      var picIdsShuffled = {"bronze": randomize(12), "silver": randomize(8), "gold" : randomize(4)};
      var picIdsIdxs = {"bronze": 0, "silver": 0, "gold" : 0};
      return {
        pick : function(color) {
          var idx = picIdsIdxs[color];
          picIdsIdxs[color] = (picIdsIdxs[color] + 1) % picIdsShuffled[color].length;
          return picIdsShuffled[color][idx];
        }
      }
    },
    createTravelSelector: function() {
      var travelEntries = [];
      var travelParams = undefined;
      return {
        push: (entry) => {
          for (var travel of travelEntries) {
            if (travel.type == entry.type) {
              switch(travel.type){
                case "card" : if (travel.id == entry.id) return; break;
                case "assistant" : if (travel.num == entry.num) return; break;
                case "guardian" : if (travel.num == entry.num) return; break;
              }
            }
          }
          travelEntries.push(entry);
        },
        get: () => {return travelEntries;},
        setParams : (params) => {travelParams = params;},
        getParams : () => {return travelParams;},
        clear: () => {
          travelParams = undefined;
          travelEntries = [];
        }
      };
    },
    makeTempleTile: function(color, tileNum, id) {
      var templeDiv = dojo.create("div");
      dojo.addClass(templeDiv, "temple-tile " + color + " tile-num-" + tileNum);
      if (id) {
        templeDiv.dataset.num = tileNum;
        templeDiv.dataset.tileId = id;
      }
      return templeDiv;
    },
    makeMeeple: function(siteMeeples) {
      var playerMeeples = {};
      for (var playerId of Object.keys(this.gamedatas.players))
        playerMeeples[playerId] = [];

      for (var siteMeeple of siteMeeples)
        playerMeeples[siteMeeple.playerId].push({site: siteMeeple.site, slot: siteMeeple.slot});

      for (var playerId of Object.keys(this.gamedatas.players)) {
        while (playerMeeples[playerId].length < 2) {
          playerMeeples[playerId].unshift({site: "hand"});
        }
      }

      for (var playerId in playerMeeples) {
        for (var i in playerMeeples[playerId]) {
          var meeple = playerMeeples[playerId][i];
          var color = this.playerColor(playerId);
          var handMeeple = (meeple.site == "hand");
          var placeDiv = handMeeple ? dojo.query(".camp-" + playerId)[0] : dojo.query(".arnak-board")[0];

          var meepleDiv = dojo.create("div");
          if (handMeeple) {
            this.addOverviewMeeple(playerId);
          }
          else {
            dojo.addClass(meepleDiv, "onboard");
            meepleDiv.dataset.position = meeple.site;
            meepleDiv.dataset.slot = meeple.slot;

            var p = this.workerPosition(meeple.site, meeple.slot);
            dojo.style(meepleDiv, "left", p.x + "px");
            dojo.style(meepleDiv, "top", p.y + "px");
          }

          dojo.addClass(meepleDiv, "meeple meeple-" + i + " " + color);
          dojo.place(meepleDiv, placeDiv);
        }
      }
    },
    addOverviewMeeple(playerId) {
      var resWrap = dojo.query(".counter-wrap.meeple", this.bga.playerPanels.getElement(playerId))[0];
      var color = this.playerColor(playerId);
      var overviewMeeple = dojo.create("div", {class: "meeple " + color});
      dojo.place(overviewMeeple, resWrap);
    },
    playerColor: function(playerId) {
      return {
        "ff0000": "red",
        "008000": "green",
        "0000ff": "blue",
        "ffa500": "yellow"
      }[this.gamedatas.players[playerId]?this.gamedatas.players[playerId].color : undefined];
    },
    campDiv: function(playerId) {
      var newArea = dojo.query(".player-area")[0].cloneNode(true);
      var newCamp = dojo.query(".player-camp", newArea)[0];
      dojo.addClass(newArea, "area-" + playerId);
      dojo.removeClass(newCamp);
      dojo.addClass(newCamp, "player-camp opp-camp camp-" + playerId + " " + this.playerColor(playerId));
      dojo.addClass(newArea, "opp-area")
      return newArea;
    },
    cardDiv: function(card, playerId = this.player_id) {
      var wrap = dojo.create("div");
      var flipWrap = dojo.create("div");
      var rotateWrap = dojo.create("div");
      var result = dojo.create("div");
      var front = dojo.create("div");
      var back = dojo.create("div");
      dojo.addClass(front, "card front");
      dojo.addClass(result, "card card-outer");
      dojo.addClass(back, "card back");
      dojo.addClass(wrap, "card-wrap");
      dojo.addClass(flipWrap, "card-flip-wrap");
      dojo.addClass(rotateWrap, "card-rotate-wrap");
      this.addCardClass(front, card.type, card.num, playerId);
      if (card.type != "back") {
        result.id = "card-" + card.id;

        result.dataset.cardid = card.id;
        result.dataset.cardnum = card.num;
        result.dataset.cardtype = card.type;
      }
      dojo.place(front, flipWrap);
      dojo.place(back, flipWrap);
      dojo.place(flipWrap, rotateWrap);
      dojo.place(rotateWrap, wrap);
      dojo.place(wrap, result);

      return result;
    },
    assistantDiv: function(num, gold, ready) {
      var assDiv = dojo.create("div");
      dojo.addClass(assDiv, "assistant");
      assDiv.id = "assistant-" + num;

      var rotateWrap = dojo.create("div");
      dojo.addClass(rotateWrap, "assistant-inner assistant-" +num + " " + (gold ? "gold" : "") + " " + (ready ? "" : "exhausted"));
      assDiv.dataset.num = num;
      dojo.place(rotateWrap, assDiv);
      return assDiv;
    },
    newSite: function(size, num, position) {
      var board = dojo.query(".arnak-board")[0];

      var siteWrap = position.type ? undefined : dojo.query(`.location-wrap[data-position=${position}]`)[0];
      if (!siteWrap) {
        siteWrap = dojo.create("div");
        dojo.addClass(siteWrap, "location-wrap " + size);
        siteWrap.dataset.position = position;
        if (position.type) {
          var cardDiv = dojo.query(`.card[data-cardtype='art'][data-cardnum=${position.id}]`)[0];
          var left = dojo.style(cardDiv, "left");
          var top = dojo.style(cardDiv, "top");
          siteWrap.style.left = left + "px";
          siteWrap.style.top = top + "px";
          siteWrap.style.transform = "scale(0.7)";
        }
        else {
          dojo.style(siteWrap, "left", this.siteBoxes[position].x + "%");
          dojo.style(siteWrap, "top", this.siteBoxes[position].y + "%");
          dojo.place(siteWrap, board);
        }
      }

      var siteDiv = dojo.create("div");
      siteDiv.dataset.num = num;
      siteDiv.dataset.size = size;
      var size = size;
      dojo.addClass(siteDiv, "location " + size + " location-" + num + " location-position-" + position);
      siteDiv.id = "site-" + size + "-" + num;
      dojo.place(siteDiv, siteWrap, "first");

      if (position.type) {
        dojo.place(siteWrap, cardDiv.parentNode);
        setTimeout(function(el, app) {app.fadeOutAndDestroy(el);}, 4500, siteWrap, this);
      }
    },
    boonDiv: function(num, format, playerId) {
      var result = dojo.create("div");
      var flipWrap = dojo.create("div");
      var front = dojo.create("div");
      var back = dojo.create("div");
      dojo.addClass(result, "boon-wrap boon-" + num);
      dojo.addClass(flipWrap, "boon-flip-wrap");

      dojo.addClass(front, format);
      dojo.addClass(front, "boon front boon-" + num);
      dojo.addClass(back, "boon back boon-back");

      dojo.connect(front, "click", this, "boonEffect");
      dojo.connect(back, "click", this, "displayBoons");
      front.dataset.num = num;
      front.dataset.playerId = playerId;
      back.dataset.num = num;
      back.dataset.playerId = playerId;
      dojo.place(front, flipWrap);
      dojo.place(back, flipWrap);
      dojo.place(flipWrap, result);
      return result;
    },
    newGuard: function(position, num) {
      var siteWrap = dojo.query(`.location-wrap[data-position=${position}]`)[0];
      if (!siteWrap) {
        console.log("Trying to put guardian to undiscovered location. Weird");
        return;
      }
      var guardDiv = dojo.create("div");
      var guardWrap = dojo.create("div");
      guardWrap.dataset.num = num;
      dojo.addClass(guardDiv, "guardian guardian-" + num);
      guardDiv.id = "guardian-" + num;
      dojo.addClass(guardWrap, "guardian-wrap guardian-" + num);
      dojo.place(guardDiv, guardWrap);
      dojo.place(guardWrap, siteWrap);
    },
    addCardClass(frontDiv, type, num, playerId = this.player_id) {
      frontDiv.className = "card front " + this.playerColor(playerId);
      if (type == "item" || type == "art")
        dojo.addClass(frontDiv, type + " " + type + "-" + num);
      else if (type == "basic") {
        switch(num) {
          case "exploreship":
            dojo.addClass(frontDiv, "exploration ship");
            break;
          case "explorecar":
            dojo.addClass(frontDiv, "exploration car");
            break;
          case "fundship":
            dojo.addClass(frontDiv, "funding ship");
            break;
          case "fundcar":
            dojo.addClass(frontDiv, "funding car");
            break;
          case "fear":
            dojo.addClass(frontDiv, "fear");
            break;
        }
      }
    },
    addScoringTable: function(notif) {
      if (dojo.query("#score-wrap").length) {
        return;
      }
      this.counters = {};
      var scoreWrap = dojo.create("div", {id: "score-wrap"});
      var scoreTable = dojo.create("table", {id: "score-table"});
      dojo.place(scoreTable, scoreWrap);
      var parent = dojo.query(".area-" + this.player_id)[0];
      if (parent) {
        dojo.place(scoreWrap, parent);
      }
      else {
        dojo.place(scoreWrap, dojo.query(".arnak-board")[0]);
      }
      for (var row of ["name", "research", "temple", "idols", "guardians", "cards", "fear", "total"]) {
        var tr = dojo.create("tr", {id: "score-" + row});
        dojo.place(tr, scoreTable);
        for (var playerId in this.gamedatas.players) {
          var p = this.gamedatas.players[playerId];
          var tdId = "score-" + row + "-" + playerId;
          var td = dojo.create("td", {id: tdId});
          dojo.place(td, tr);
          if (row == "name") {
            this.counters[playerId] = {};
            td.innerHTML = p.name;
            td.style.color = "#" + p.color;
          }
          else {
            var c = new ebg.counter();
            c.create(tdId);
            c.setValue(0);
            this.counters[playerId][row] = c;
          }
        }
      }
    },
    updatePlayerCards: function(playerId) {
      var handAmt = this.hands[playerId].size();
      if (playerId == this.player_id) {
        this.updateHand(playerId);
      }
      else {
        var numDiv = dojo.byId("hand-amt-" + playerId);
        numDiv.innerHTML = handAmt;
        dojo.query(".player-name", numDiv.parentNode)[0].style.color = "#" + this.gamedatas.players[playerId].color;
      }
      dojo.query(".counter-number-handsize", this.bga.playerPanels.getElement(playerId))[0].innerHTML = handAmt;
      this.updatePlay(playerId);
      this.updateDeck(playerId);
      this.updateSupplyCounters();
      this.updateRemovedCards();
    },
    updateHand: function(playerId = this.player_id) {
      var handDiv = dojo.query(".camp-" + playerId)[0];
      var areaDiv = dojo.query(".area-" + playerId)[0];
      var size = this.keep.size() + this.hand.size() + this.earring.size();
      var dx = [0, 0, 29, 27, 21, 18][Math.min(size,5)];
      var scaleRatio = 0.48;
      var endGame = (this.gamedatas.gamestate.name == "gameEnd" || this.gamedatas.gamestate.name == "scoring");
      var cardsPlaced = 0;
      var numRows = Math.floor((size - 1) / 5) + 1;

      dojo.style(areaDiv, "padding-top", (endGame ? 300 : 25 + 255 * Math.max(numRows,1)) + "px");

      var placeCard = (card) => {
        var moving = card.moveFrom;
        if (moving) {
          if (card.moveFrom != "hand")
            this.moveFromPlace(card, playerId);
          delete card.moveFrom;
        }

        var x = 2 + (cardsPlaced % 5) * dx;
        var y = -(85 + Math.floor(cardsPlaced / 5) * 85);

        var transformParams = {
          rr: 0,
          scaleRatio: 0.48,
          flipped: false
        };

        if (!card.div) {
          card.div = this.cardDiv(card);
          dojo.place(card.div, handDiv);
          this.setCardEvents(card, playerId);
          this.addTooltipHtml("card-" + card.id, this.tooltips.card(card.type, card.num, this.playerColor(playerId)), this.tooltipDelay);

          this.cardTransform(card.div, transformParams);
          this.cardSetCoords(card.div,x,y);
        }
        else {
          setTimeout (() => {
            if (moving)
              this.cardTransform(card.div, transformParams);
            this.cardSetCoords(card.div,x,y);
          }, 0);
        }

        dojo.addClass(card.div, "hand");
        dojo.style(card.div, "z-index", 51 + cardsPlaced);

        ++cardsPlaced;
      }
      this.keep.foreach(function(card) {
        placeCard(card);
      });
      this.hand.foreach(function(card) {
        placeCard(card);
        dojo.removeClass(card.div, "blueSelection");
      });
      this.earring.foreach(function(card) {
        placeCard(card);
        dojo.addClass(card.div, "blueSelection");
      });
    },
    updateDeck: function(playerId) {
      var pos = 0;
      var handDiv = dojo.query(".camp-" + playerId)[0];
      this.decks[playerId].foreach((card) => {
        var moving = card.moveFrom;
        if (moving) {
          if (card.moveFrom != "deck") {
            this.moveFromPlace(card, playerId);
            card.type = "back";
            delete card.id;
            delete card.num;

            card.div.id = "";
            delete card.div.dataset.cardid;
            delete card.div.dataset.cardtype;
            delete card.div.dataset.cardnum;
          }
          delete card.moveFrom;
        }

        var x = 3  + (Math.random() - 0.5) * 2;
        var y = 10 + (Math.random() - 0.5) * 0.3
        var transformParams = {
          rr: (Math.random() - 0.5) * 17.2,
          scaleRatio: 0.48,
          flipped: true
        };

        if (!card.div) {
          card.div = this.cardDiv(card);
          this.cardTransform(card.div, transformParams);
          this.cardSetCoords(card.div,x,y);
        }
        else {
          if (moving) {
            setTimeout(() => {
              this.cardTransform(card.div, transformParams);
              this.cardSetCoords(card.div,x,y);
            }, 0);
          }
        }

        dojo.addClass(card.div, "deck");
        card.div.style["z-index"] = "";
        dojo.place(card.div, handDiv, pos++);
      });

      var n = dojo.query(".camp-" + playerId + " .deck-amt")[0];
      n.innerHTML = this.decks[playerId].size();
    },
    updateRemovedCards() {
      for (var player in this.hands) {
        if (player != this.player_id)
          this.hands[player].update(this.fadeOutAndDestroy);
      }
      this.artDeck.update(this.fadeOutAndDestroy);
      this.itemDeck.update(this.fadeOutAndDestroy);
      this.artExile.update(this.fadeOutAndDestroy);
      this.itemExile.update(this.fadeOutAndDestroy);
      this.remover.update(this.fadeOutAndDestroy);
    },
    updateWorkers: function() {
      var boardDiv = dojo.query(".player-camp")[0];
    },
    updateIdols: function(playerId) {
      var campDiv = dojo.query(".camp-" + playerId)[0];
      var playerResources = this.gamedatas.players[playerId].resources;

      function setIdolAmount(idolArray, size) {
        while (idolArray.length > Math.max(0, size))
          dojo.destroy(idolArray.pop())
        while (idolArray.length < size) {
          var idolDiv = dojo.create("div", {class: "idol-wrap"});
          idolArray.push(idolDiv);
          dojo.place(dojo.create("div", {class: "idol back"}), idolDiv);
          dojo.place(idolDiv, campDiv);
        }
      }
      setIdolAmount(this.slotted[playerId], 4 - playerResources.idol_slot);
      setIdolAmount(this.idols[playerId], playerResources.idol);

      function setIdolPosition(idolDiv, x, y) {
        idolDiv.style.left = 312 + (x * 60.5) + "px";
        idolDiv.style.top = (17 + y * 70) + "px";
      }

      for (var i = 0; i < this.slotted[playerId].length; ++i)
        setIdolPosition(this.slotted[playerId][i], i, 0);

      var startx = this.slotted[playerId].length % 4;
      for (var i = 0; i < this.idols[playerId].length; ++i) {
        var x = (i < 4) ? ((startx + i) % 4) : (i%4);
        var y = Math.floor(i/4) + 1;
        setIdolPosition(this.idols[playerId][i], x, y);
      }
    },
    updateResource: function(playerId, resName) {
      if (this.travelResources().includes(resName)) {
        this.updateTravelIcons(playerId);
      }
      else {
        var resNumber = dojo.query(".counter-number-" + resName, this.bga.playerPanels.getElement(playerId))[0];
        resNumber.innerHTML = this.gamedatas.players[playerId].resources[resName];
      }
    },
    updateTravelIcons: function(playerId) {
      var playerResources = this.gamedatas.players[playerId].resources;

      var placeIcon = 0;
      var travelWrap = dojo.query(".travel-icons-wrap", this.bga.playerPanels.getElement(playerId))[0];
      for (var resName of this.travelResources()) {
        var divIcons = dojo.query("." + resName, travelWrap);
        var amt = playerResources[resName];
        for (var i = amt; i < divIcons.length; i++)
          this.fadeOutAndDestroy(divIcons[i]);
        for (var i = divIcons.length; i < amt; i++) {
          var iconDiv = dojo.create("div", {class: "icon " + resName});
          dojo.place(iconDiv, travelWrap, placeIcon + divIcons.length);
        }
        placeIcon+= amt;
      }
      dojo.style(travelWrap, "display", (placeIcon > 0) ? "" : "none");
    },
    updatePlay: function(playerId) {
      var handDiv = dojo.query(".camp-" + playerId)[0];
      var areaDiv = dojo.query(".area-" + playerId)[0];
      var play = this.plays[playerId];
      var dx = [0,0, 25, 18, 17, 16, 15][Math.min(play.size(),6)];
      var endGame = (this.gamedatas.gamestate.name == "gameEnd" || this.gamedatas.gamestate.name == "scoring");
      var cardsPlaced = 0;
      var numRows = Math.floor((play.size() - 1) / 6) + 1;

      dojo.style(areaDiv, "padding-bottom", 222 * Math.max(numRows,1) + "px");

      play.foreach((card) => {
        var x = 2 + (cardsPlaced % 6) * dx;
        var y = 110 + Math.floor(cardsPlaced / 6) * 70;
        var z = (endGame ? (200 - cardsPlaced) : (100 + cardsPlaced));

        var rx = (Math.random() - 0.5) * 0.5;
        var ry = (Math.random() - 0.5) * 0.2;

        var transformParams = {
          rr: (Math.random() - 0.5) * 5,
          scaleRatio: 0.38,
          flipped: false
        };

        var moving = card.moveFrom;
        if (moving) {
          if (card.moveFrom != "play")
            this.moveFromPlace(card, playerId);
          delete card.moveFrom;
        }
        if(!card.div) {
          card.div = this.cardDiv(card, playerId);
          if (card.justPlayed)
            dojo.addClass(card.div, "just-played");
          dojo.place(card.div, handDiv, endGame ? "last" : "first");
          this.setCardEvents(card, playerId);

          this.cardTransform(card.div, transformParams);
          this.cardSetCoords(card.div, x + rx, y + ry);
        }
        else {
          setTimeout(() => {
            if (moving)
              this.cardTransform(card.div, transformParams);
            this.cardSetCoords(card.div, x + rx, y + ry);
          });
        }

        dojo.addClass(card.div, "play");
        dojo.style(card.div, "z-index", z);

        ++cardsPlaced;
      });
    },
    makeDiscards(cards, player_id) {
      var cardsDiv = dojo.create("div", {class: "discarded-cards"});
      var boardDiv = dojo.query(".area-" + this.player_id)[0];
      dojo.place(cardsDiv, boardDiv, "after");
      var x = 30;
      var y = 30;
      for (var card of cards) {
        card.type = "item";
        var cardDiv = this.cardDiv(card);

        dojo.connect(cardDiv, "click", this, "selectFromExile");
        dojo.place(cardDiv, cardsDiv);
        this.addTooltipHtml("card-" + card.id, this.tooltips.card(card.type, card.num), this.tooltipDelay);

        x += 110;
        if (x >= 600) {
          y += 180;
          cardsDiv.style.height = (y + 200) + "px";
          x = 30;
        }
      }

    },
    updatePlayerGuards(playerId) {
      var player = this.gamedatas.players[playerId];
      var handDiv = dojo.query(".player-camp.camp-" + playerId)[0];

      var ratio = 0.5;
      var smallBoonWidth = 76 * ratio;
      var normalBoonWidth = 114 * ratio;
      var backBoonWidth = 134 * ratio;
      var overlap = 114 * ratio;
      var margin = 24 * ratio;
      var rightBorder =  1140 * ratio;
      
      var left = rightBorder;
      var count = 0;
      var usedBoonsDisplayed = this.boonsBeingShown[playerId] !== undefined || this.gamedatas.gamestate.name == "getBoonBack";
      var placeGuard = (guardNum, available) => {
        var boonDiv = dojo.query(".boon-wrap.boon-" + guardNum)[0];

        var displayed = available || usedBoonsDisplayed;
        var format = ((Object.keys(this.material.guardians[guardNum].boon)[0] == "travel")? "small" : "normal");
        if (!boonDiv) {
          boonDiv = this.boonDiv(guardNum, format, playerId);
          dojo.place(boonDiv, handDiv);
        }
        var flipWrapDiv = dojo.query(".boon-flip-wrap", boonDiv)[0];
        dojo.toggleClass(flipWrapDiv, "flipped", !displayed);
        var dx = 0;
        if (displayed) {
          if (format == "small")
            dx = -smallBoonWidth;
          else if (format == "normal")
            dx = -normalBoonWidth;
        }
        else {
          dx = -backBoonWidth;
          if (count > 0)
            dx += overlap + margin;
        }
        dx -= margin;

        left += dx;
        boonDiv.style.left = left + "px";

        var top = displayed ? 236 : 222;
        boonDiv.style["z-index"] = 10 + count++;
        boonDiv.style.top = top + "px";
        boonDiv.style.transform = "";
      }
      for (var guardNum of player.boons.used)
        placeGuard(guardNum, false);
      var usedBoonleft = left;
      for (var guardNum of player.boons.available)
        placeGuard(guardNum, true);

      var usedAreaDiv = dojo.query(".used-boons-area", handDiv)[0];
      usedAreaDiv.style.width = (usedBoonsDisplayed ? (rightBorder - usedBoonleft) : 0) + "px";
      usedAreaDiv.style.left = (usedBoonsDisplayed ? (usedBoonleft - margin/2) : (rightBorder - backBoonWidth/2 - margin)) + "px";
      
    },
    updateSiteTooltips() {
      for (var positionId = 0; positionId < 17; ++positionId) {
        var wrap = dojo.query(`.location-wrap[data-position=${positionId}]`)[0];
        var site = undefined;
        var guard = undefined;
        if (wrap) {
          site = dojo.query(".location", wrap)[0];
          guard = dojo.query(".guardian-wrap", wrap)[0];
        }
        this.addTooltipHtml("site-box-" + positionId,
          this.tooltips.siteBox(positionId,
            site ? {num: site.dataset.num,
             size: site.dataset.size
            } : undefined,
            guard ?{num: guard.dataset.num} : undefined), this.tooltipDelay);
      }
    },
    updateTempleTooltips() {
      for (var pos = 1; pos <= 6; ++pos) {
        var n = this.gamedatas.temple_tile[pos].amt;
        if (n > 0) {
          this.addTooltipHtml("temple-tile-wrap-" + pos, this.tooltips.temple(pos, n), this.tooltipDelay);
        }
      }
    },
    updateSupply() {
      var x = 1;
      var dx = 17.08;
      var maxArtSize = this.round;
      var maxItemSize = 6 - this.round;
      if (this.artSupply.size() > maxArtSize || this.itemSupply.size() > maxItemSize) {
        dx = 14.2;
      }
      var y = 5;
      var scaleRatio = 0.27;
      var boardDiv = dojo.query(".arnak-board")[0];

      var placeCard = (card) => {
        if (!card.div) {
          card.div = this.cardDiv(card);
          dojo.connect(card.div, "click", this, "supplyClick");

          dojo.place(card.div, boardDiv);
          this.addTooltipHtml("card-" + card.id, this.tooltips.card(card.type, card.num), this.tooltipDelay);
        }

        dojo.style(card.div, "transform", `scale(${scaleRatio}, ${scaleRatio})`)
        dojo.style(card.div, "left", x + "%");
        dojo.style(card.div, "top", y + "%");
        dojo.addClass(card.div, "supply");
        x += dx;
      };

      if (this.artSupply.size() <= maxArtSize)
        x += dx * (maxArtSize - this.artSupply.size());
      this.artSupply.rforeach(placeCard);
      this.itemSupply.foreach(placeCard);

      this.updateSupplyCounters();
      this.updateRemovedCards();
    },
    updateSupplyCounters() {
      dojo.query(".item-deck-number")[0].innerHTML = this.itemDeck.size();
      dojo.query(".art-deck-number")[0].innerHTML = this.artDeck.size();
      dojo.query(".item-exile-number")[0].innerHTML = this.itemExile.size();
      dojo.query(".art-exile-number")[0].innerHTML = this.artExile.size();
    },
    updateResearchTrack: function() {
      var board = dojo.query(".arnak-board")[0];
      for (var i = 0; i <= 14; ++i) {
        var box = this.researchBoxes[this.gamedatas.bird_temple ? 0 : 1][i];
        var spaceObjects = [];
        for (var playerId in this.gamedatas.players) {
          var playerResearch = this.gamedatas.players[playerId].research;
          if (playerResearch.research_glass == i) {
            spaceObjects.push({type: "glass", player: playerId, rank: playerResearch.temple_rank});
          }
          if (playerResearch.research_book == i) {
            spaceObjects.push({type: "book", player: playerId, feathers: playerResearch.feathers});
          }
        }
        if (i == 14) {
          spaceObjects.sort((a, b) => a.rank - b.rank);
        }
        var dx = 3.8;
        var basex = box.x + box.w/2 - spaceObjects.length * dx / 2;
        var basey = box.y + box.h / 2 - dx / 2;

        for (var j in spaceObjects) {
          var s = spaceObjects[j];
          var toMove = dojo.byId("research-" + s.type + "-" + s.player);
          var x = basex + j * dx;
          var y = basey;
          if (i == 14) {
            x = box.x + 3.3 + j * 5.2;
            y = box.y + 0.2;
          }
          else if (i == 8 && dojo.query(".assistant.position-special1")[0]) {
            var pos = +j;
            if (pos > 1) {
              pos += 2.5;
            }
            x = box.x + 0.5 + pos * dx;
          }
          if (toMove) {
            dojo.style(toMove, "left", x + "%");
            dojo.style(toMove, "top", y + "%");
          }
          if (s.type == "book") {
            var featherDivs = dojo.query(".research-feathers-" + s.player);
            for (var k = s.feathers; k < featherDivs.length; k++) {
              this.fadeOutAndDestroy(featherDivs[k]);
            }
            for (var k = featherDivs.length; k < s.feathers; k++) {
              var arrowDiv = dojo.create("div");
              dojo.addClass(arrowDiv, "research-feathers-" + s.player);
              dojo.addClass(arrowDiv, "feathers icon arrowhead");
              dojo.place(arrowDiv, board);
              featherDivs.push(arrowDiv);
            }
            var step = (s.feathers <= 2) ? 2 : (2/(s.feathers - 1));
            var firstPos = (s.feathers <= 2) ? (2 - s.feathers) : 0;
            for (var k = 0; k < s.feathers; k++) {
              dojo.style(featherDivs[k], "left", (x + step*k + firstPos) + "%");
              dojo.style(featherDivs[k], "top", (y + 0.1) + "%");
            }
          }
        }
      }
    },
    updateEffects(playerId) {
      var effectsWrap = dojo.query(".effects-wrap", this.bga.playerPanels.getElement(playerId))[0];
      var playerEffects = this.gamedatas.players[playerId].effects;
      for (var i = 0; i < playerEffects.length; i++) {
        var effect =  playerEffects[i];
        var effectDiv = dojo.query(".effect." + effect, effectsWrap)[0];
        if (!effectDiv)
          effectDiv = this.effectDiv(effect);
        dojo.place(effectDiv, effectsWrap, i);
        this.addTooltipHtml(effectDiv.id, this.tooltips.effect(effect), this.tooltipDelay);
      }
      var allEffectsDiv = dojo.query(".effect", effectsWrap);
      for (var i = playerEffects.length; i < allEffectsDiv.length; i++)
        this.fadeOutAndDestroy(allEffectsDiv[i]);
    },
    effectDiv(effect) {
      var effectDiv = dojo.create("div", {class: "effect " + effect, id: effect + "-tooltip"});
      if (effect == "guardians-ocarina") {
        dojo.place(dojo.create("div", {class: "icon boot"}), effectDiv);
        dojo.place(dojo.create("div", {class: "icon ship"}), effectDiv);
        dojo.place(dojo.create("div", {class: "icon car"}), effectDiv);
        dojo.place(dojo.create("div", {class: "arrow", innerHTML: "➞"}), effectDiv);
        dojo.place(dojo.create("div", {class: "icon plane"}), effectDiv);
      }
      else if (effect == "war-mask") {
        dojo.place(dojo.create("div", {class: "icon archaeologist"}), effectDiv);
        dojo.place(dojo.create("div", {class: "icon guardian"}), effectDiv);
        dojo.place(dojo.create("div", {class: "arrow", innerHTML: "➞"}), effectDiv);
        dojo.place(dojo.create("div", {class: "icon fear"}), effectDiv);
        dojo.place(dojo.create("div", {class: "cross", innerHTML: "✖"}), effectDiv);
      }
      else if (effect == "the-golden-wing") {
        dojo.place(dojo.create("div", {class: "icon coins"}), effectDiv);
        dojo.place(dojo.create("div", {class: "arrow", innerHTML: "➞"}), effectDiv);
        dojo.place(dojo.create("div", {class: "icon plane"}), effectDiv);
      }
      else if (effect == "plaster-casting") {
        dojo.place(dojo.create("div", {class: "icon overcome"}), effectDiv);
        dojo.place(dojo.create("div", {class: "arrow", innerHTML: "➞"}), effectDiv);
        dojo.place(dojo.create("div", {class: "icon tablet"}), effectDiv);
      }
      return effectDiv;
    },
    updateScore() {

      for (var playerId in this.gamedatas.players) {
        var player = this.gamedatas.players[playerId];
        if (player.scoreBreakdown) {
          for (var category of ["research", "temple", "idols", "guardians", "cards", "fear"]) {
            this.counters[playerId][category].setValue(player.scoreBreakdown[category]);
          }
          this.counters[playerId].total.setValue(player.score);
        }
      }
    },
    revealTokens: function(tokens) {
      var x = 186;
      for (var token of Object.values(tokens)) {
        var targetToken = dojo.query(`.research-bonus[data-id=${token.id}]`)[0];
        targetToken.dataset.type = token.bonus_type;
        dojo.removeClass(targetToken, "reward-hidden");
        dojo.addClass(targetToken, "reward-" + targetToken.dataset.type);
        targetToken.style.left = x + "px";
        x -= 40;
      }
    },
    specialAssistants: function(assistants) {
      var position = 1;
      for (assistant of assistants) {
        var aNum = assistant.num;
        var assDiv = dojo.query(`.assistant[data-num=${aNum}]`)[0];
        var board = dojo.query(".arnak-board")[0];
        if (!assDiv) {
          assDiv = this.assistantDiv(aNum, assistant.gold, assistant.ready);
          this.setAssistantPosition(assDiv, "special" + position);
          dojo.place(assDiv, board);
          this.addTooltipHtml(assDiv.id, this.tooltips.assistant(aNum, assistant.gold));
          dojo.connect(assDiv, "click", this, "assistantClick");
        }
        ++position;
      }
    },
    cardTransform(cardDiv, params) {
      dojo.style(cardDiv, "transform", `scale(${params.scaleRatio}, ${params.scaleRatio})`);
      dojo.query(".card-rotate-wrap", cardDiv).style("transform", `rotate(${params.rr}deg)`);
      dojo.query(".card-flip-wrap", cardDiv).toggleClass("flipped", params.flipped);
    },
    cardSetCoords(cardDiv, x, y) {
      dojo.style(cardDiv, "left", x + "%");
      dojo.style(cardDiv, "top", y + "%");
    },
    moveFromPlace(card, playerId) {
      var handDiv = dojo.query(".camp-" + playerId)[0];
      dojo.removeClass(card.div, card.moveFrom);
      if (card.moveFrom == "supply") {
        var targetB = handDiv.getBoundingClientRect();
        var divB = card.div.getBoundingClientRect();
        var x = divB.x - targetB.x;
        var y = divB.y - targetB.y;
        var s = targetB.width / handDiv.offsetWidth;
        x += (1-s) * (x) * (1/s);
        y += (1-s) * (y) * (1/s);

        var newDiv = card.div.cloneNode(true);
        dojo.destroy(card.div);
        dojo.style(newDiv, "left", x + "px");
        dojo.style(newDiv, "top", y + "px");
        card.div = newDiv;
        dojo.place(card.div, handDiv);
        this.setCardEvents(card, playerId);
      }
      else if(card.moveFrom == "deck") {
        var newEl = card.div.cloneNode(true);
        card.div.parentNode.replaceChild(newEl, card.div);  // remove events, because official ways simply don't work

        newEl.id = "card-" + card.id;
        newEl.dataset.cardid = card.id;
        newEl.dataset.cardnum = card.num;
        newEl.dataset.cardtype = card.type;

        var front = dojo.query(".front", newEl)[0];
        this.addCardClass(front, card.type, card.num);
        dojo.destroy(card.div);
        card.div = newEl;
        dojo.place(card.div, handDiv);
        this.setCardEvents(card, playerId);
      }
      else if(card.moveFrom == "play") {
        delete card.justPlayed;
        dojo.removeClass(card.div, "just-played");
      }
    },
    setCardEvents(card, playerId) {
      dojo.connect(card.div, "click", this, "handClick");
      this.addTooltipHtml("card-" + card.id, this.tooltips.card(card.type, card.num, this.playerColor(playerId)), this.tooltipDelay);
    },
    workerPosition(siteNo, spotIdx) {
      var board = dojo.query(".arnak-board")[0];
      var bw = board.offsetWidth;
      var bh = board.offsetHeight;;
      var b = this.siteBoxes[siteNo];
      if (!b) {
        debugger;
      }
      var x = b.x + b.w/2 - 3.2;
      var y = b.y + b.h;
      if (siteNo < 5) {
        x -= 3;
        if (spotIdx == 1) {
          x += 6;
        }
      }
      x = x * bw / 100;
      y = y * bh / 100;
      return {x: x, y: y};
    },
    playerPass(playerId, pass = true) {
      if (pass)
        this.bga.gameui.disablePlayerPanel(playerId);
      else
        this.bga.gameui.enablePlayerPanel(playerId)
    },
    handClick: function(evt, force = false) {
      var cardDiv = evt.target;
      var cardId = evt.target.dataset.cardid;
      var hand = dojo.hasClass(evt.target, "hand");
      var legit = true;
      if (!hand) {
        legit = ["idolExile", "mayExile", "researchExile", "assExile", "guardExile", "exileForCard", "hairpinExile", "selectKnife", "selectCrossbow"].indexOf(this.gamedatas.gamestate.name) > -1;
      }
      if (!legit) {
        return;
      }
      var cl = evt.target.classList;
      if (!force && cl.contains("exilable") && (evt.target.dataset.cardtype == "art" || evt.target.dataset.cardtype == "item")) {
        this.confirmationDialog( _("You are about to exile a non-start card. Are you sure?"), dojo.hitch(
          this, function() {
            this.handClick(evt, true);
          } )
        );
        return;
      }

      var stateArgs = this.stateArgs.get();
      switch(this.gamedatas.gamestate.name) {
        case "payTravel":
          //TODO: check if travel is enough
          this.stateArgs.pushTravel({type: "card", id: cardDiv.dataset.cardid});
          dojo.addClass(cardDiv, "selected");
          this.paidTravel();
          break;
        case "mustDiscard": case "mustDiscardFree": case "mayDiscard":
          this.ajaxcall("/arnak/arnak/discardCard.html", {
            cardId: cardId,
            lock: true
          }, this, function(result) {});
          break;
        case "idolExile": case "mayExile":
          this.ajaxcall("/arnak/arnak/exile.html", {
            cardId: cardId,
            lock: true
          }, this, function(result) {});
          var args = this.gamedatas.gamestate.args;
          var i;
          if (args && args.indexOf && (i = args.indexOf("exile") > -1)) {
            args.splice(i, 1);
          }
          break;
        case "researchExile":
          this.ajaxcall("/arnak/arnak/useResearchToken.html", {
            tokenId: stateArgs.selectedToken,
            arg: btoa(cardId),
            lock: true
          }, this, function(result) {});
          break;
        case "assExile":
          this.ajaxcall("/arnak/arnak/useAssistant.html", {
            assArg: btoa(cardId),
            assNum: stateArgs.assistantNum,
            payment: btoa(JSON.stringify({})),
            lock: true
          }, this, function(result) {});
          break;
        case "guardExile":
          this.ajaxcall("/arnak/arnak/useGuard.html", {
            guardArg: btoa(cardId),
            guardNum: stateArgs.selectedGuard,
            lock: true
          }, this, function(result) {});
          break;
        case "guardDiscard":
          this.ajaxcall("/arnak/arnak/moveToSite.html", {
            siteId: stateArgs.guardianSelected,
            movePayment: btoa(JSON.stringify([{type: "card", id: cardId}])),
            lock: true
          }, this, function(result) {});
          break;
        case "exileForCard": case "discardForCard":
          this.ajaxcall("/arnak/arnak/playCard.html", {
            arg: btoa(cardId),
            cardId: stateArgs.card.id,
            lock: true
          }, this, function(result) {});
          break;
        case "hairpinExile":
          this.stateArgs.set({hairpinExile: cardId});
          this.setClientState("hairpinSite", {descriptionmyturn: _("You must select a site to activate"), args: this.stateArgs.get()});
          for( var site of dojo.query(".location-wrap.basic") ) {
            var position = dojo.attr(site,"data-position");
            if( dojo.query(`.meeple[data-position=${position}]`) == 0 ) {
              site.classList.add("highlight-turn");
            }
          }
          break;
        case "artEarringSelectKeep": case "artEarringSelectTopdeck":
          this.ajaxcall("/arnak/arnak/selectCard.html", {
            cardId: cardId,
            lock: true
          }, this, function(result) {});
          break;
        case "selectKnife":
          this.addKnifeBonus("exile", cardId);
          break;
        case "selectCrossbow":
          this.addCrossbowExile(cardId);
          break;
        case "decideKeep":
          var keepSelection = this.stateArgs.get().keepSelection;
          if (dojo.hasClass(cardDiv, "selected")) {
            keepSelection.splice(keepSelection.indexOf(cardId), 1);
            dojo.removeClass(cardDiv, "selected");
          }
          else {
            keepSelection.push(cardId);
            dojo.addClass(cardDiv, "selected");
          }
          dojo.byId("keep-num").innerHTML = keepSelection.length;
          break;
        default:
          this.playCard(cardId);
          break;
      }
    },
    selectFromExile: function(evt) {
      cardId = evt.target.dataset.cardid;
      this.ajaxcall("/arnak/arnak/getFromExile.html", {
        cardId: cardId,
        lock: true
      }, this, function(result) {});
    },
    playCard: function(cardId) {
      var cardDiv = dojo.byId("card-" + cardId);
      var type = cardDiv.dataset.cardtype;
      var num = cardDiv.dataset.cardnum;
      this.stateArgs.set({card: {id: cardId, type: type, num: num}});

      var cardInfo = this.material.cards[type][num];

      var cantPlay = this.gamedatas.gamestate.name == "afterMain" && (type == "art" || (cardInfo.action != "free" && cardInfo.action != "freeOrPass" && cardInfo.action != "none"));
      if (cantPlay) {
        this.showMessage(_("You already played a main action this turn"), "error");
        return;
      }
      var color = this.playerColor(this.player_id);
      dojo.addClass(cardDiv, "active");
      if (type === "item") {
        switch(cardInfo.varname) {
          case "Item_Watch":
          case "Item_Chronometer":
            this.setClientState("choosePass", {descriptionmyturn: _("Select one option"), args: this.stateArgs.get()});
            break;
          case "Item_Parrot":
          case "Item_Rope":
          case "Item_Grappling_Hook":
            this.setClientState("discardForCard", {descriptionmyturn: _("Discard a card for the effect"), args: this.stateArgs.get()});
            break;
          case "Item_Machete":
          case "Item_Torch":
          case "Item_Axe":
          case "Item_Hammer":
            this.setClientState("exileForCard", {descriptionmyturn: _("You may exile a card"), args: this.stateArgs.get()});
            break;
          case "Item_Airdrop":
          case "Item_Shipping_Crate":
            this.setClientState("selectItem", {descriptionmyturn: _("Select an item from the supply"), args: this.stateArgs.get()});
            dojo.query(".card.supply[data-cardtype='item']").addClass("highlight-turn");
            break;
          case "Item_Whip":
            this.setClientState("selectArt", {descriptionmyturn: _("Select an artifact from the supply"), args: this.stateArgs.get()});
            dojo.query(".card.supply[data-cardtype='art']").addClass("highlight-turn");
            break;
          case "Item_Binoculars":
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site"), args: this.stateArgs.get()});
            dojo.query(".location-wrap.small").addClass("highlight-turn");
            break;
          case "Item_Tent":
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site"), args: this.stateArgs.get()});
            for (var candidate of dojo.query(".location-wrap")) {
              var pos = candidate.dataset.position;
              if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`)[0]) {
                candidate.classList.add("highlight-turn");
              }
            }
            break;
          case "Item_Revolver":
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site"), args: this.stateArgs.get()});
            for (var candidate of dojo.query(".guardian-wrap")) {
              var pos = candidate.parentNode.dataset.position;
              if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length > 0) {
                candidate.parentNode.classList.add("highlight-turn");
              }
            }
            break;
          case "Item_Bear_Trap":
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site"), args: this.stateArgs.get()});
            for (var candidate of dojo.query(".guardian-wrap")) {
              var pos = candidate.parentNode.dataset.position;
              if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length == dojo.query(`.meeple.onboard[data-position=${pos}]`).length) {
                candidate.parentNode.classList.add("highlight-turn");
              }
            }
            break;
          case "Item_Lantern":
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site"), args: this.stateArgs.get()});
            dojo.query(".location-wrap.basic").addClass("highlight-turn");
            break;
          case "Item_Dog":
          case "Item_Kitten":
          case "Item_Puppy":
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site"), args: this.stateArgs.get()});
            var highlightOccupied = (cardInfo.varname == "Item_Kitten");
            for( var site of dojo.query(".location-wrap.basic") ) {
              var position = dojo.attr(site,"data-position");
              if( highlightOccupied != (dojo.query(`.meeple[data-position=${position}]`) == 0) ) {
                site.classList.add("highlight-turn");
              }
            }
            break;
          case "Item_Journal":
            this.setClientState("selectResearch", {descriptionmyturn: _("Select a research space"), args: this.stateArgs.get()});
            //dojo.query(".research-box").addClass("highlight-turn");
            break;
          case "Item_Army_Knife":
            this.stateArgs.set({knifeBonuses:{}});
            this.setClientState("selectKnife", {descriptionmyturn: _("Select 2 bonuses (click a card to exile)"), args: this.stateArgs.get()});
            break;
          case "Item_Crossbow":
            var allGuardians = this.gamedatas.players[this.player_id].resources.guardian;
            for (var candidate of dojo.query(".guardian-wrap")) {
              var pos = candidate.parentNode.dataset.position;
              if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length > 0) {
                allGuardians++;
              }
            }
            var maxBonus = Math.min(3, allGuardians);
            this.stateArgs.set({crossbowBonuses: {size: maxBonus, selection: {}}});
            this.setClientState("selectCrossbow", {descriptionmyturn: this.fsr(_("Select ${quantity} cards to exile or compass."), {quantity: maxBonus}), args: this.stateArgs.get()});
            break;
          case "Item_Metal_Detector":
            this.setClientState("metalDetector", {descriptionmyturn: _("Buy artifact or"), args: this.stateArgs.get()});
            dojo.query(".card.supply[data-cardtype='art']").addClass("highlight-turn");
            break;
          case "Item_Calendar":
            if (this.round == 1 || this.round == 2) {
              this.setClientState("exileForCard", {descriptionmyturn: _("You may exile a card"), args: this.stateArgs.get()});
            }
            else if(this.round == 5) {
              this.setClientState("getBoonBack", {descriptionmyturn: _("You may get back a guardian boon"), args: this.stateArgs.get()});
            }
            else {
              dojo.removeClass(cardDiv, "active");
              this.ajaxcall("/arnak/arnak/playCard.html", {
                cardId: cardId,
                lock: true
              }, this, function(result) {});
            }
            break;
          case "Item_Rope_Ladder":
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site"), args: this.stateArgs.get()});
            var meeplePos = [];
            var allowedRows = [];
            function toRow (position){ return Math.max(0, Math.floor((position - 1)/4));};
            for (var candidate of dojo.query(".location-wrap")) {
              var pos = candidate.dataset.position;
              if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`)[0]) {
                var row = toRow(pos);
                if (row < 3)
                  allowedRows.push(row+1);
              }
            }
            for (var candidate of dojo.query(".location-wrap")) {
              var pos = candidate.dataset.position;
              if (allowedRows.includes(toRow(pos)))
                candidate.classList.add("highlight-turn");
            }
            break;
          case "Item_Thermometer":
            this.setClientState("thermometer", {descriptionmyturn: _("You may select one option"), args: this.stateArgs.get()});
            break;
          case "Item_Llama":
            this.stateArgs.upgrades(1);
            this.setClientState("cardUpgrade", {descriptionmyturn: _("You may select one option"), args: this.stateArgs.get()});
            break;
          case "Item_Fancy_Tea_Set":
            this.setClientState("artSelectAss", {descriptionmyturn: _("You must choose an assistant to refresh"), args: this.stateArgs.get()});
            dojo.query(".camp-" + this.player_id + " .assistant").addClass("highlight-turn");
            break;
          case "Item_Idol_Research":
            this.setClientState("selectIdolBonus", {descriptionmyturn: _("You must choose an idol slot effect"), args: this.stateArgs.get()});
            dojo.query(`.camp-${this.player_id} .idol-bonus`).addClass("idol-highlight");
            break;
          default:
            dojo.removeClass(cardDiv, "active");
            this.ajaxcall("/arnak/arnak/playCard.html", {
              cardId: cardId,
              lock: true
            }, this, function(result) {});
            break;
        }
      }
      else if (type === "art") {
        if (!this.artClientState(num)) {
          dojo.removeClass(cardDiv, "active");
          this.ajaxcall("/arnak/arnak/playCard.html", {
            cardId: cardId,
            lock: true
          }, this, function(result) {});
        }
      }
      else {
        dojo.removeClass(cardDiv, "active");
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: cardId,
          lock: true
        }, this, function(result) {});
      }
    },
    artClientState(artNum) {
      if (!this.isCurrentPlayerActive()) {
        return;
      }
      var playerId = this.player_id;
      var color = this.playerColor(this.player_id);
      var stateSet = true;
      dojo.query(`.card[data-cardtype=art][data-cardnum=${artNum}] .card.front`).addClass("active");
      var cardInfo = this.material.cards["art"][artNum];
      switch(cardInfo.varname) {
        case "Artifact_Pathfinders_Sandals":
        case "Artifact_Pathfinders_Staff":
        case "Artifact_Pathfinders_Mantle":
          var workersOnBoard = dojo.query(".meeple.onboard." + this.playerColor(this.player_id));
          switch(workersOnBoard.length) {
            case 0:
              this.showMessage("No workers on board to relocate", "error");
              break;
            case 1:
              this.stateArgs.set({relocateFrom: workersOnBoard[0].dataset.position});
              this.setClientState("selectRelocateTo", {descriptionmyturn: _("Select space to relocate to"), args: this.stateArgs.get()});
              this.highlightRelocateTo();
              break;
            default:
              this.setClientState("selectRelocateFrom", {descriptionmyturn: _("Select space to relocate from"), args: this.stateArgs.get()});
              this.highlightRelocateFrom();
              break;
          }
          break;
        case "Artifact_Guardians_Crown":
          this.setClientState("selectRelocateFrom", {descriptionmyturn: _("Select a guardian to relocate"), args: this.stateArgs.get()});
          for (var candidate of dojo.query(".guardian-wrap")) {
            var pos = candidate.parentNode.dataset.position;
            if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length > 0) {
              candidate.classList.add("highlight-turn");
            }
          }
          break;
        case "Artifact_Ritual_Dagger":
        case "Artifact_Mortar":
          this.setClientState("exileForCard", {descriptionmyturn: _("You may exile a card"), args: this.stateArgs.get()});
          break;
        case "Artifact_Crystal_Earring":
          this.stateArgs.set({maxAmt: 3});
          this.setClientState("selectCardAmt", {descriptionmyturn: _("You must select how many cards to draw"), args: this.stateArgs.get()});
          break;
        case "Artifact_Inscribed_Blade":
          this.setClientState("selectResearchDiscount", {descriptionmyturn: _("You must select discount"), args: this.stateArgs.get()});
          break;
        case "Artifact_Obsidian_Earring":
          this.stateArgs.set({maxAmt: 2});
          this.setClientState("selectCardAmt", {descriptionmyturn: _("You must select how many cards to draw"), args: this.stateArgs.get()});
          break;
        case "Artifact_Monkey_Medallion":
        case "Artifact_Ominous_Medaillon":
          this.setClientState("selectItem", {descriptionmyturn: _("You must select an item from the supply"), args: this.stateArgs.get()});
          dojo.query(".card.supply[data-cardtype='item']").addClass("highlight-turn");
          break;
        case "Artifact_Guardians_Ocarina":
          this.stateArgs.selectedSites(1);
          this.setClientState("selectCardSite", {descriptionmyturn: _("You must select a site"), args: this.stateArgs.get()});
          this.highlightRelocateFrom();
          break;
        case "Artifact_War_Club":
        case "Artifact_Ominous_Warpaint":
          this.stateArgs.selectedSites(1);
          this.setClientState("selectCardSite", {descriptionmyturn: _("You must select a site"), args: this.stateArgs.get()});
          for (var candidate of dojo.query(".guardian-wrap")) {
            var pos = candidate.parentNode.dataset.position;
            if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length > 0) {
              candidate.parentNode.classList.add("highlight-turn");
            }
          }

          break;
        case "Artifact_Tigerclaw_Hairpin":
          this.setClientState("hairpinExile", {descriptionmyturn: _("You may exile a card"), args: this.stateArgs.get()});
          break;
        case "Artifact_Sundial":
          this.setClientState("choosePass", {descriptionmyturn: _("Select one option"), args: this.stateArgs.get()});
          break;
        case "Artifact_Decorated_Horn":
          this.setClientState("hornSelectAss", {descriptionmyturn: _("Select an asssistant to replace"), args: this.stateArgs.get()});

          dojo.query(".camp-" + playerId + " .assistant").addClass("highlight-turn");
          break;
        case "Artifact_Star_Charts":
          this.stateArgs.set({cost: "coin"});
          this.setClientState("payArtExtra", {descriptionmyturn: _("Pay 1 coin"), args: this.stateArgs.get()});
          break;
        case "Artifact_Traders_Scales":
        case "Artifact_Traders_Coins":
        case "Artifact_Totem_of_Trade":
        case "Artifact_Beads_of_Mourning":
        case "Artifact_Ominous_Chalice":
          var upgradesNeeded = 1;
          if (cardInfo.varname == "Artifact_Totem_of_Trade")
            upgradesNeeded = 2;
          if (cardInfo.varname == "Artifact_Beads_of_Mourning") {
            var count = 0;
            function countFears(card){if(card.type == "basic" && card.num == "fear") count++;}
            this.hand.foreach(countFears);
            this.plays[playerId].foreach(countFears);
            upgradesNeeded = Math.min(3, count + 1);
          }
          this.stateArgs.upgrades(upgradesNeeded);
          var descriptionPrefix = (upgradesNeeded > 1)?_("First upgarde : "):"";
          this.setClientState("cardUpgrade", {descriptionmyturn: descriptionPrefix + _("You may select one option"), args: this.stateArgs.get()});
          break;
        case "Artifact_Ceremonial_Rattle":
          this.setClientState("artSelectAss", {descriptionmyturn: _("You must choose an assistant to refresh"), args: this.stateArgs.get()});
          dojo.query(".camp-" + playerId + " .assistant").addClass("highlight-turn");
          break;
        case "Artifact_Sacred_Drum":
          this.setClientState("discardForCard", {descriptionmyturn: _("You must discard a card for the effect"), args: this.stateArgs.get()});
          break;
        case "Artifact_Idol_of_Ara_Anu":
        case "Artifact_Inscribed_Blade":
        case "Artifact_Turquoise_Statue":
        case "Artifact_Albaster_Statue":
          this.setClientState("selectResearch", {descriptionmyturn: _("You must select a research space (or a temple tile)"), args: this.stateArgs.get()});
          //dojo.query(".research-box, .temple-tile").addClass("highlight-turn");
          break;
        case "Artifact_Guiding_Skull":
          this.stateArgs.set({cost: "compass"});
          this.setClientState("payArtExtra", {descriptionmyturn: _("Pay 1 compass"), args: this.stateArgs.get()});
          break;
        case "Artifact_Charmers_Flute":
          this.setClientState("selectCardSiteOrAssistant", {descriptionmyturn: _("Choose an assistant to refresh or an occupied site"), args: this.stateArgs.get()});
          for (var candidate of dojo.query(".location-wrap.small")) {
            var pos = candidate.dataset.position;
            if (dojo.query(`.meeple.onboard[data-position=${pos}]`).length - dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length > 0) {
              candidate.classList.add("highlight-turn");
            }
          }
          dojo.query(".camp-" + playerId + " .assistant").addClass("highlight-turn");
          break;
        case "Artifact_Mirror_Stone":
          this.stateArgs.selectedSites(1);
          this.setClientState("selectCardSite", {descriptionmyturn: _("You must select a site"), args: this.stateArgs.get()});
          for (var candidate of dojo.query(".location-wrap.basic, .location-wrap.small")) {
            var pos = candidate.dataset.position;
            if (dojo.query(`.meeple.onboard[data-position=${pos}]`).length > 0) {
              candidate.classList.add("highlight-turn");
            }
          }
          break;
        case "Artifact_Waystones":
          var smallSites = dojo.query(".location-wrap.small");
          if (smallSites.length > 1) {
            this.stateArgs.selectedSites(3);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select first site to swap"), args: this.stateArgs.get()});
          }
          else if(smallSites.length == 1) {
            this.stateArgs.selectedSites(1);
            this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site to activate"), args: this.stateArgs.get()});
          }
          else {
            this.showMessage("No available level 1 site", "error");
          }
          smallSites.addClass("highlight-turn");
          break;
        case "Artifact_Sunstone_Amulet":
          this.setClientState("selectArt", {descriptionmyturn: _("You must select an artifact from the supply"), args: this.stateArgs.get()});
          dojo.query(".card.supply[data-cardtype='art']").addClass("highlight-turn");
          break;
        case "Artifact_Cursed_Runes":
          this.setClientState("getFearBack", {descriptionmyturn: _("You may get a fear card back"), args: this.stateArgs.get()});
          break;
        case "Artifact_Guardians_Maw":
          this.setClientState("discardBoon", {descriptionmyturn: _("You must discard a guardian boon"), args: this.stateArgs.get()});
          break;
        case "Artifact_Sistrum":
        case "Artifact_Runechime":
          this.setClientState("getBoonBack", {descriptionmyturn: _("You may get back a guardian boon"), args: this.stateArgs.get()});
          break;
        case "Artifact_Ritual_Incense":
          this.setClientState("exileForGoldAss", {descriptionmyturn: _("You can exile this card for gold assistant power"), args: this.stateArgs.get()});
          break;
        default:
          stateSet = false;
      }
      return stateSet;
    },
    highlightRelocateFrom() {
      var color = this.playerColor(this.player_id);
      for (var candidate of dojo.query(".location-wrap")) {
        var pos = candidate.dataset.position;
        if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length > 0) {
          candidate.classList.add("highlight-turn");
        }
      }
    },
    highlightRelocateTo() {
      var artifact = this.stateArgs.get().card;
      var artVarName = this.material.cards[artifact.type][artifact.num].varname;
      if( artVarName == "Artifact_Guardians_Crown" ) {
        var guardianPositions = []
        for (var candidate of dojo.query(".guardian-wrap")) {
          guardianPositions.push(candidate.parentNode.dataset.position);
        }

        for( var site of dojo.query(".location-wrap.basic, .location-wrap.small") ) {
          var position = dojo.attr(site,"data-position");
          if( dojo.query(`.meeple[data-position=${position}]`).length < 1 && !guardianPositions.includes(position))
            site.classList.add("highlight-turn");
        }
      }
      if( artVarName == "Artifact_Pathfinders_Sandals" || artVarName == "Artifact_Pathfinders_Staff") {
        for( var site of dojo.query(".location-wrap.basic") ) {
          var position = dojo.attr(site,"data-position");
          if( dojo.query(`.meeple[data-position=${position}], .blocking-tile[data-position=${position}]`).length < 2 )
            site.classList.add("highlight-turn");
        }
      }
      if( artVarName == "Artifact_Pathfinders_Staff" || artVarName == "Artifact_Pathfinders_Mantle") {
        for( var site of dojo.query(".location-wrap.small") ) {
          var position = dojo.attr(site,"data-position");
          if( dojo.query(`.meeple[data-position=${position}]`).length < 1 )
            site.classList.add("highlight-turn");
        }
      }
      if( artVarName == "Artifact_Pathfinders_Mantle") {
        for( var site of dojo.query(".location-wrap.big") ) {
          var position = dojo.attr(site,"data-position");
          if( dojo.query(`.meeple[data-position=${position}]`).length < 1 )
            site.classList.add("highlight-turn");
        }
      }
    },
    paidTravel: function() {
      var travelSelected = this.stateArgs.get().travelSelected;
      var params = travelSelected.getParams();
      if (params) {
        switch(params.mode) {
          case "site":
            this.ajaxcall("/arnak/arnak/moveToSite.html", {
              siteId: params.id,
              movePayment: btoa(JSON.stringify(travelSelected.get())),
              lock: true
            }, this, function(result) {});
            break;
          case "assistant":
            this.ajaxcall("/arnak/arnak/useAssistant.html", {
              assNum: params.id,
              assArg: btoa(JSON.stringify(travelSelected.get())),
              payment: btoa(JSON.stringify({})),
              lock: true
            }, this, function(result) {});
            break;
        }
      }
    },
    displayDeck: function(evt) {
      var oldDisplay = dojo.query(".deck-display-wrap")[0];
      var targetId = evt.target.dataset.id;
      for (var b of dojo.query(".display-deck")) {
        b.innerHTML = _("Display player's deck");
      }
      if (oldDisplay) {
        var oldId = oldDisplay.dataset.id;
        if (oldId == targetId) {
          oldDisplay.remove();

          return;
        }
        oldDisplay.remove();
      }
      evt.target.innerHTML = _("Hide player's deck");
      this.ajaxcall("/arnak/arnak/displayDeck.html", {
        playerId: targetId,
        lock: true
      }, this, function(result) {});
    },
    displayDiscard: function(evt) {
      var oldDisplay = dojo.query(".deck-display-wrap")[0];
      if (oldDisplay) {
        oldDisplay.remove();
        evt.target.innerHTML = _("Display discarded items");
        return;
      }
      evt.target.innerHTML = _("Hide discarded items");
      this.ajaxcall("/arnak/arnak/displayDiscard.html", {
        lock: true
      }, this, function(result) {});
    },
    supplyClick: function(evt) {
      // TODO: check state

      var cardDiv = evt.target;
      var stateArgs = this.stateArgs.get();
      switch(this.gamedatas.gamestate.name) {
        case "selectArt": case "selectItem":
          this.ajaxcall("/arnak/arnak/playCard.html", {
            arg: btoa(JSON.stringify({cardId: cardDiv.dataset.cardid})),
            cardId: stateArgs.card.id,
            lock: true
          }, this, function(result) {});
          break;
        case "selectSupply":
          this.ajaxcall("/arnak/arnak/useAssistant.html", {
            assNum: stateArgs.assistantNum,
            assArg: btoa(cardDiv.dataset.cardid),
            payment: btoa(JSON.stringify({})),
            lock: true
          }, this, function(result) {});
          break;
        case "metalDetector":
          this.metalDetectorFn({cardId: cardDiv.dataset.cardid})();
          break;
        default:
          this.ajaxcall("/arnak/arnak/buyCard.html", {
            cardId: cardDiv.dataset.cardid,
            payment: btoa(JSON.stringify({})),
            lock: true
          }, this, function(result) {});
      }
    },
    cancelBuy : function(evt) {
      var cardDiv = evt.target;
      this.ajaxcall("/arnak/arnak/cancelBuy.html", {
        lock: true
      }, this, function(result) {});
    },
    siteClick: function(evt) {
      var siteDiv = evt.target;

      if (this.gamedatas.gamestate.name == "afterMain") {
        this.showMessage(_("You already played a main action this turn"), "error");
        return;
      }

      var siteSelected = +siteDiv.dataset.id;
      var stateArgs = this.stateArgs.get();
      switch(this.gamedatas.gamestate.name) {
        case "selectCardSite":
          this.stateArgs.addSelectedSite(+siteDiv.dataset.id);
          if (!this.stateArgs.enoughSelectedSites()) {
            switch (this.material.cards[stateArgs.card.type][stateArgs.card.num].varname) {
              case "Artifact_Star_Charts":
                this.setClientState("selectCardSite", {descriptionmyturn: _("Select second basecamp site to activate"), args: stateArgs});
                break;
              case "Artifact_Waystones":
                var selected = stateArgs.selectedSites.selected;
                if (selected.length == 1) {
                  this.setClientState("selectCardSite", {descriptionmyturn: _("Select second site to swap"), args: stateArgs});
                }
                else if (selected.length == 2){
                  this.setClientState("selectCardSite", {descriptionmyturn: _("Select a site to activate"), args: stateArgs});
                }
                break;
            }
          }
          else {
            this.ajaxcall("/arnak/arnak/playCard.html", {
              cardId: stateArgs.card.id,
              arg: btoa(JSON.stringify(stateArgs.selectedSites.selected)),
              lock: true
            }, this, function(result) {}, this.cancelClientstate );
          }
          break;
        case "selectRelocateFrom":
          this.stateArgs.set({relocateFrom: siteSelected});
          this.setClientState("selectRelocateTo", {descriptionmyturn: _("You must select space to relocate to"), args: stateArgs});
          this.highlightRelocateTo();
          break;
        case "selectRelocateTo":
          this.ajaxcall("/arnak/arnak/playCard.html", {
            cardId: stateArgs.card.id,
            arg: btoa(JSON.stringify({from: stateArgs.relocateFrom, to: siteSelected})),
            lock: true
          }, this, function(result) {}, this.cancelClientstate);
          break;
        case "hairpinSite":
          this.ajaxcall("/arnak/arnak/playCard.html", {
            cardId: stateArgs.card.id,
            arg: btoa(JSON.stringify({site: siteSelected, exile: stateArgs.hairpinExile})),
            lock: true
          }, this, function(result) {});
          break;
        case "selectCardSiteOrAssistant":
          this.ajaxcall("/arnak/arnak/playCard.html", {
            cardId: stateArgs.card.id,
            arg: btoa(JSON.stringify({assistant: false, siteId: siteSelected})),
            lock: true
          }, this, function(result) {}, this.cancelClientstate );
          break;
        default:
          var siteDiscovered = dojo.query(".location-position-" + siteSelected)[0];
          if (dojo.hasClass(siteDiv, "selected") || (siteDiscovered && dojo.hasClass(siteDiscovered, "selected"))) {
            this.cancelClientstate();
            return;
          }

          this.stateArgs.setTravelParams({mode: "site", id: siteSelected});
          this.stateArgs.set({guardianSelected: siteSelected});
          dojo.query(".site-box.selected, .location.selected").removeClass("selected");
          if (siteSelected > 4 && siteDiscovered) {
            dojo.addClass(siteDiscovered, "selected");
          }
          else {
            dojo.addClass(evt.target, "selected");
          }
          this.paidTravel();
      }
    },
    researchClick: function(evt) {
      var stateArgs = this.stateArgs.get();
      if (dojo.hasClass(evt.target, "research-bonus")) {
        var id = evt.target.dataset.id;
        var type = evt.target.dataset.type;
        this.stateArgs.set({selectedToken: id});
        switch(type) {
          case "upgrade":
            this.setClientState("researchUpgrade", {descriptionmyturn: _("Choose upgrade"), args: this.stateArgs.get()});
            break;
          case "exile":
            this.setClientState("researchExile", {descriptionmyturn: _("Choose a card to exile"), args: this.stateArgs.get()});
            break;
          default:
            this.ajaxcall("/arnak/arnak/useResearchToken.html", {
              tokenId: id,
              lock: true
            }, this, function(result) {});
        }
      }
      else {
        var id = evt.target.dataset.research_id;
        switch(this.gamedatas.gamestate.name) {
          case "selectResearch":
            var arg = stateArgs.researchDiscount ? JSON.stringify({discount: stateArgs.researchDiscount, research: id}) : id;
            this.ajaxcall("/arnak/arnak/playCard.html", {
              cardId: stateArgs.card.id,
              arg: btoa(arg),
              lock: true
            }, this, function(result) {});
            break;
          default:
            this.ajaxcall("/arnak/arnak/research.html", {
              researchId: id,
              lock: true
            }, this, function(result) {});
        }
      }
    },
    templeClick: function(evt) {
      var stateArgs = this.stateArgs.get();
      if (this.gamedatas.gamestate.name == "selectResearch") {
        var args = {temple: evt.target.dataset.tileId};
        if (stateArgs.researchDiscount) {
          args.discount = stateArgs.researchDiscount;
        }
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: stateArgs.card.id,
          arg: btoa(JSON.stringify(args)),
          lock: true
        }, this, function(result) {});
      }
      else {
        this.ajaxcall("/arnak/arnak/getTempleTile.html", {
          tileNum: evt.target.dataset.tileId,
          lock: true
        }, this, function(result) {});
      }
    },
    assistantClick: function(evt) {
      var num = +evt.target.dataset.num;
      var gold = dojo.hasClass(dojo.query(".assistant-inner", evt.target)[0], "gold");
      if (this.gamedatas.gamestate.name == "artActivateAss") {
        // activating gold side of assistant on the board
        gold = this.gamedatas.gamestate.args.gold;
      }
      var stateArgs = this.stateArgs.get();
      var exhausted = dojo.hasClass(dojo.query(".assistant-inner", evt.target)[0], "exhausted");
      var inHand = dojo.hasClass(evt.target.parentNode, "camp-" + this.player_id);
      if (inHand && this.gamedatas.gamestate["name"] == "hornSelectAss") {
        this.stateArgs.set({hornOld: num});
        this.setClientState("hornSelectNew", {descriptionmyturn: _("Select a new assistant"), args: this.stateArgs.get()});
        dojo.query(".arnak-board .assistant:is(.position-stack1, .position-stack2, .position-stack3)").addClass("highlight-turn");
        return;
      }
      if (!inHand && this.gamedatas.gamestate["name"] == "hornSelectNew") {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: stateArgs.card.id,
          arg: btoa(JSON.stringify({oldAss: stateArgs.hornOld, newAss: num})),
          lock: true
        }, this, function(result) {});
        return;
      }
      if (this.gamedatas.gamestate["name"] == "selectCardSiteOrAssistant") {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: stateArgs.card.id,
          arg: btoa(JSON.stringify({assistant: true, assNum: num})),
          lock: true
        }, this, function(result) {});
        return;
      }
      if (this.gamedatas.gamestate["name"] == "artSelectAss") {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: stateArgs.card.id,
          arg: btoa(num),
          lock: true
        }, this, function(result) {});
        return;
      }
      var a = this.gamedatas.gamestate.args;
      var spec;
      if (a) {
        var spec = a.special;
      }
      var playInHand = !exhausted && inHand && spec != "assistant-gold";
      var activateAssistant = this.gamedatas.gamestate.name == "artActivateAss";
      var callAction = false;
      if (this.isCurrentPlayerActive() && (playInHand || activateAssistant)) {
        var assistantEffect = this.material.assistants[num][gold?"gold":"silver"];
        var state = this.gamedatas.gamestate.name;
        if ("travel" in assistantEffect && state == "payTravel") {
          this.stateArgs.pushTravel({type: "assistant", num: num});
          dojo.addClass(evt.target, "selected");
          this.paidTravel();
        }
        else if ("payboot" in assistantEffect) {
          this.stateArgs.setTravelParams({mode: "assistant", id: num});
          this.paidTravel();
        }
        else if ("resourcesChoice" in assistantEffect) {
          this.stateArgs.set({assistantNum: num});
          this.setClientState("assJewelArrowhead", {descriptionmyturn: _("Select resource"), args: this.stateArgs.get()});
        }
        else if ("exile" in assistantEffect) {
          this.stateArgs.set({assistantNum: num});
          this.setClientState("assExile", {descriptionmyturn: _("Select card to exile"), args: this.stateArgs.get()});
        }
        else if ("discount" in assistantEffect && (activateAssistant || state == "selectAction")) {
          this.stateArgs.set({assistantNum: num});
          this.setClientState("selectSupply", {descriptionmyturn: _("Select card to buy"), args : this.stateArgs.get()});
          dojo.query(".card.supply").addClass("highlight-turn");
        }
        else if ("upgrade" in assistantEffect) {
          this.stateArgs.set({assistantNum: num});
          this.setClientState("assUpgrade", {descriptionmyturn: _("Select upgrade"), args: this.stateArgs.get()});
        }
        else {
          callAction = true;
        }
      }
      else {
        callAction = true;
      }
      if (callAction) {
        this.ajaxcall("/arnak/arnak/useAssistant.html", {
          assNum: num,
          arg: "",
          payment: btoa(JSON.stringify({})),
          lock: true
        }, this, function(result) {});
      }
    },
    boonEffect: function(evt) {
      var num = +evt.target.dataset.num;
      if (this.gamedatas.gamestate.name == "discardBoon" || this.gamedatas.gamestate.name == "getBoonBack") {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: this.stateArgs.get().card.id,
          arg: btoa(JSON.stringify({use: true, num: num})),
          lock: true
        }, this, function(result) {});
        return;
      }

      this.stateArgs.set({selectedGuard: num});
      var boonEffect = Object.keys(this.material.guardians[num].boon)[0];
      switch(boonEffect) {
        case "card":
          this.ajaxcall("/arnak/arnak/useGuard.html", {
            guardNum: num,
            arg: "",
            lock: true
          }, this, function(result) {});
          break;
        case "exile":
          this.setClientState("guardExile", {descriptionmyturn: _("Select card to exile"), args: this.stateArgs.get()});
          break;
        case "upgrade":
          this.setClientState("guardUpgrade", {descriptionmyturn: _("Select upgrade"), args: this.stateArgs.get()});
          break;
        case "travel":
          this.stateArgs.pushTravel({type: "guardian", num: num});
          dojo.addClass(evt.target, "selected");
          this.paidTravel();
          break;
      }
    },
    displayBoons: function(evt) {
      var playerId = evt.target.dataset.playerId;
      this.boonsBeingShown[playerId] = setTimeout(() => {
        this.boonsBeingShown[playerId] = undefined;
        this.updatePlayerGuards(playerId);
      },5000);
      this.updatePlayerGuards(playerId);
    },
    cancelTravel: function(evt) {
      this.ajaxcall("/arnak/arnak/cancelTravel.html", {
        lock: true
      }, this, function(result) {});
    },
    cancelClientstate: function(evt) {
      this.restoreServerGameState();
      dojo.query(".active").removeClass("active");
      dojo.query(".selected").removeClass("selected");
      dojo.query(".blueSelection").removeClass("blueSelection");
    },
    buyPlane: function(evt) {
      this.stateArgs.pushTravel({type: "buyplane"});
      this.paidTravel();
    },
    playerTravelIconFn: function(travelType) {
      return (evt) => {
        this.stateArgs.pushTravel({type: "playedTokens", token: travelType});
        this.paidTravel();
      };
    },
    travelOptionFn: function(travelOption) {
      return (evt) => {
        this.stateArgs.pushTravel({type: "choice", num: travelOption});
        this.paidTravel();
      };
    },
    cancelExile: function(evt) {
      var stateArgs = this.stateArgs.get();
      switch(this.gamedatas.gamestate.name) {
        case "idolExile":
          this.ajaxcall("/arnak/arnak/cancelIdolExile.html", {  lock: true
          }, this, function(result) {});
          break;
        case "mayExile":
          this.ajaxcall("/arnak/arnak/cancelExile.html", {    lock: true
          }, this, function(result) {});
          break;
        case "researchExile":
          this.ajaxcall("/arnak/arnak/useResearchToken.html", {
            tokenId: stateArgs.selectedToken,
            arg: btoa("cancel"),
            lock: true
          }, this, function(result) {});
          break;
        case "assExile":
          this.ajaxcall("/arnak/arnak/useAssistant.html", {
            assArg: btoa("cancel"),
            assNum: stateArgs.assistantNum,
            payment: btoa(JSON.stringify({})),
            lock: true
          }, this, function(result) {});
          break;
        case "exileForCard":
          this.ajaxcall("/arnak/arnak/playCard.html", {
            arg: btoa("cancel"),
            cardId: stateArgs.card.id,
            lock: true
          }, this, function(result) {});
          break;
        case "hairpinExile":
          this.stateArgs.set({hairpinExile: "cancel"});
          this.setClientState("hairpinSite", {descriptionmyturn: _("You must select a site to activate"), args: this.stateArgs.get()});
          for( var site of dojo.query(".location-wrap.basic") ) {
            var position = dojo.attr(site,"data-position");
            if( dojo.query(`.meeple[data-position=${position}]`) == 0 ) {
              site.classList.add("highlight-turn");
            }
          }
          break;
        case "exileForCard":
          this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: stateArgs.card.id,
          arg: btoa("cancel"),
          lock: true
        }, this, function(result) {});
          break;
      }
    },
    cancelDiscard: function(evt) {
      this.ajaxcall("/arnak/arnak/cancelShellDiscard.html", {    lock: true
      }, this, function(result) {});
    },
    planeCompass: function(evt) {
      this.ajaxcall("/arnak/arnak/planeCompass.html", {lock: true

      }, this, function(result) {});
    },
    uncoverFn: function(uncover) {
      return () => {
        this.ajaxcall("/arnak/arnak/uncoverIdol.html", {
          choice: (uncover ? 1 : 0),
          lock: true
        }, this, function(result) {});
      };
    },
    upgrade: function(type) {
      var stateArgs = this.stateArgs.get();
      switch(this.gamedatas.gamestate.name) {
        case "AskResourceUpgrade":
          console.log(type);
          this.bgaPerformAction('actUpgradeResource', {upgradeType: type});
          break;
        case "assUpgrade":
          this.ajaxcall("/arnak/arnak/useAssistant.html", {
            assNum: stateArgs.assistantNum,
            assArg: btoa(type),
            payment: btoa(JSON.stringify({})),
            lock: true
          }, this, function(result) {});
          break;
        case "researchUpgrade":
          this.ajaxcall("/arnak/arnak/useResearchToken.html", {
            tokenId: stateArgs.selectedToken,
            arg: btoa(type),
            lock: true
          }, this, function(result) {});
          break;
        case "guardUpgrade":
          this.ajaxcall("/arnak/arnak/useGuard.html", {
            guardArg: btoa(type),
            guardNum: stateArgs.selectedGuard,
            lock: true
          }, this, function(result) {});
          break;
        case "cardUpgrade":
          this.stateArgs.addUpgrade(type);
          if (!this.stateArgs.enoughUpgrades()) {
            var descriptionPrefix = (this.stateArgs.get().upgrades.choices.length < 2)?_("Second upgarde"):_("Third upgrade");
            this.setClientState("cardUpgrade", {descriptionmyturn: descriptionPrefix + " : " + _("You may select one option"), args: this.stateArgs.get()});
          }
          else {
            var stateArgs = this.stateArgs.get();
            var card = stateArgs.card;
            var varName = this.material.cards[card.type][card.num].varname;
            var args = {};
            if (varName == "Item_Thermometer")
              args = {upgrade: stateArgs.upgrades.choices[0], compass: stateArgs.numCompass};
            else
              args = stateArgs.upgrades.choices;

            this.ajaxcall("/arnak/arnak/playCard.html", {
              cardId: card.id,
              arg: btoa(JSON.stringify(args)),
              lock: true
            }, this, function(result) {});
          }
          break;
        default:
          this.ajaxcall("/arnak/arnak/upgrade.html", {
            type: type,
            lock: true
          }, this, function(result) {});
      }
    },
    upgradeFn: function(type) {
      return function(evt) {
        this.upgrade(type);
      };
    },
    selectCardAmt1: function(evt) {
      this.selectCardAmt(1);
    },
    selectCardAmt2: function(evt) {
      this.selectCardAmt(2);
    },
    selectCardAmt3: function(evt) {
      this.selectCardAmt(3);
    },
    selectCardAmt(amt) {
      this.ajaxcall("/arnak/arnak/playCard.html", {
        cardId: this.stateArgs.get().card.id,
        arg: btoa(amt),
        lock: true
      }, this, function(result) {});
    },
    getArrowhead: function(evt) {
      this.useJewelArrowheadAssistant("arrowhead");
    },
    getJewel: function(evt) {
      this.useJewelArrowheadAssistant("jewel");
    },
    addKnifeBonus(resName, cardId) {
      var knifeBonuses = this.stateArgs.get().knifeBonuses;
      if (resName == "exile") {
        var cardDivs = dojo.query(".camp-" + this.getActivePlayerId() + " :is(.hand.card, .play.card)");
        cardDivs.removeClass("blueSelection");
        if(knifeBonuses.hasOwnProperty("exile") && knifeBonuses["exile"] == cardId) {
          delete knifeBonuses["exile"];
        }
        else {
          dojo.query(`.camp-${this.getActivePlayerId()} .card[data-cardid=${cardId}] `).addClass("blueSelection");
          knifeBonuses["exile"] = cardId;
        }
      }
      else {
        var button = dojo.byId("button_knife_" + resName);
        if (knifeBonuses.hasOwnProperty(resName)) {
          delete knifeBonuses[resName];
          dojo.removeClass(button,"bgabutton_gray");
          dojo.addClass(button,"bgabutton_blue");
        }
        else {
          knifeBonuses[resName] = 1;
          dojo.removeClass(button,"bgabutton_blue");
          dojo.addClass(button,"bgabutton_gray");
        }
      }
      if (Object.keys(knifeBonuses).length == 2) {
        var bonuses = [];
        for(var bonus of Object.keys(knifeBonuses)) {
          if( bonus == "exile" )
            bonuses.push(parseInt(knifeBonuses["exile"]));
          else
            bonuses.push(bonus);
        }
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: this.stateArgs.get().card.id,
          arg: btoa(JSON.stringify(bonuses)),
          lock: true
        }, this, function(result) {}, this.cancelClientstate);
      }
    },
    updateCrossbowButton() {
      var span = dojo.query("#button_crossbow_compass span")[0];
      var buttons = dojo.query("#button_crossbow_compass div");
      var crossbowBonuses = this.stateArgs.get().crossbowBonuses;
      var numExile = Object.keys(crossbowBonuses.selection).length;
      var numCompass = crossbowBonuses.size - numExile;
      span.innerHTML = this.fsr(_("Exile ${numExile} cards"), {numExile: numExile});
      if (numCompass > 0)
        span.innerHTML += ", " + _("gain");
      else
        span.innerHTML += ", " + _("gain no compass");
      for (var i = 0; i < buttons.length; i++)
        buttons[i].style.display = (i < numCompass) ? "inline" : "none";
    },
    addCrossbowExile(cardId) {
      var divCard = dojo.query(`.camp-${this.getActivePlayerId()} .card[data-cardid=${cardId}]`)[0];
      var crossbowBonuses = this.stateArgs.get().crossbowBonuses;
      var isActive = crossbowBonuses.selection.hasOwnProperty(cardId);
      if (isActive) {
        delete crossbowBonuses.selection[cardId];
        dojo.removeClass(divCard, "blueSelection", isActive);
      }
      else if (Object.keys(crossbowBonuses.selection).length < crossbowBonuses.size) {
        dojo.addClass(divCard, "blueSelection", isActive);
        crossbowBonuses.selection[cardId] = true;
      }
      this.updateCrossbowButton();
    },
    crossbow_confirm() {
      var stateArgs = this.stateArgs.get();
      var crossbowBonuses = stateArgs.crossbowBonuses;
      var bonuses = {
        compass: crossbowBonuses.size - Object.keys(crossbowBonuses.selection).length,
        exile: Object.keys(crossbowBonuses.selection)
      };
      this.ajaxcall("/arnak/arnak/playCard.html", {
        cardId: this.stateArgs.get().card.id,
        arg: btoa(JSON.stringify(bonuses)),
        lock: true
      }, this, function(result) {}, this.cancelClientstate);
    },
    knifeBonus_coins(evt) {
      this.addKnifeBonus("coins");
    },
    knifeBonus_compass(evt) {
      this.addKnifeBonus("compass");
    },
    knifeBonus_tablet(evt) {
      this.addKnifeBonus("tablet");
    },
    starChart_coin(evt) {
      if( this.gamedatas.players[this.player_id].coins <= 0 ) {
        this.showMessage("Not enough coins", "error");
        return;
      }
      this.stateArgs.selectedSites(2);
      this.setClientState("selectCardSite", {descriptionmyturn: _("Select first site to activate"), args: this.stateArgs.get()});
      dojo.query(".location-wrap.basic").addClass("highlight-turn");
    },
    guidingSkull_compass(evt) {
      if( this.gamedatas.players[this.player_id].compass <= 0 ) {
        this.showMessage("Not enough compass", "error");
        return;
      }
      this.ajaxcall("/arnak/arnak/playCard.html", {
        cardId: this.stateArgs.get().card.id,
        lock: true
      }, this, function(result) {}, this.cancelClientstate );
    },
    answerBoolFn(answer) {
      return () => {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: this.stateArgs.get().card.id,
          arg: btoa(answer?1:0),
          lock: true
        }, this, function(result) {}, this.cancelClientstate );
      };
    },
    noBoonFn() {
      return () => {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: this.stateArgs.get().card.id,
          arg: btoa(JSON.stringify({use: false})),
          lock: true
        }, this, function(result) {});
      };
    },
    payMixed(cardId, coins, compass, activation) {
      return () => {
        if (activation.type == "player") {
          this.ajaxcall("/arnak/arnak/buyCard.html", {
            cardId: cardId,
            payment: btoa(JSON.stringify({coins: coins, compass: compass})),
            lock: true
          }, this, function(result) {}, this.cancelClientstate );
        }
        else if (activation.type == "card") {
          this.ajaxcall("/arnak/arnak/playCard.html", {
            cardId: activation.id,
            arg: btoa(JSON.stringify({cardId: cardId, payment: {coins: coins, compass: compass}})),
            lock: true
          }, this, function(result) {}, this.cancelClientstate );
        }
        else if (activation.type == "assistant") {
          this.ajaxcall("/arnak/arnak/useAssistant.html", {
            assArg: btoa(cardId),
            assNum: activation.id,
            payment: btoa(JSON.stringify({coins: coins, compass: compass})),
            lock: true
          }, this, function(result) {});
        }
      };
    },
    metalDetectorFn(choice) {
      return () => {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: this.stateArgs.get().card.id,
          arg: btoa(JSON.stringify(choice)),
          lock: true
        }, this, function(result) {}, function(result) {} );
      };
    },
    thermometerFn(choice, numCompass) {
      return () => {
        if (choice == "upgrade") {
          this.stateArgs.upgrades(1);
          this.stateArgs.set({numCompass: numCompass});
          this.setClientState("cardUpgrade", {descriptionmyturn:  _("You may select one option"), args: this.stateArgs.get()});
        }
        else if(choice == "card") {
          this.ajaxcall("/arnak/arnak/playCard.html", {
            cardId: this.stateArgs.get().card.id,
            arg: btoa(JSON.stringify({card: true})),
            lock: true
          }, this, function(result) {}, this.cancelClientstate );
        }
      };
    },
    discountResearchArrowhead(evt) {
      this.stateArgs.set({researchDiscount: "arrowhead"});
      this.setClientState("selectResearch", {descriptionmyturn: _("You must select a research space"), args: this.stateArgs.get()});
    },
    discountResearchTablet(evt) {
      this.stateArgs.set({researchDiscount: "tablet"});
      this.setClientState("selectResearch", {descriptionmyturn: _("You must select a research space"), args: this.stateArgs.get()});
    },
    useJewelArrowheadAssistant: function(type) {
      this.ajaxcall("/arnak/arnak/useAssistant.html", {
        assNum: this.stateArgs.get().assistantNum,
        assArg: btoa(type),
        payment: btoa(JSON.stringify({})),
        lock: true
      }, this, function(result) {});
    },
    clickIdolBonus: function(evt) {
      if (this.gamedatas.gamestate.name == "selectIdolBonus") {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: this.stateArgs.get().card.id,
          arg: btoa(evt.target.dataset.bonus),
          lock: true
        }, this, function(result) {});
      }
      else {
        this.ajaxcall("/arnak/arnak/idolBonus.html", {
          bonusName: evt.target.dataset.bonus,
          lock: true
        }, this, function(result) {});
      }
    },
    endTurn: function() {
      this.ajaxcall("/arnak/arnak/endTurn.html", {
        lock: true
      }, this, function(result) {});
    },
    passConfirmString: function(playCard = false) {
      var remainingActions = [];
      if (dojo.query(".counter-wrap .meeple", this.bga.playerPanels.getElement(this.player_id)).length > 0) {
        remainingActions.push(_("archaeologists remaining"));
      }
      var nonFears = 0;
      this.hand.foreach((card) => {if(card.type != "basic" || card.num != "fear") nonFears += 1;});
      if (nonFears > playCard) {
        remainingActions.push(_("playable cards remaining"));
      }
      if (dojo.query(".camp-" + this.player_id + " .assistant-inner:not(.exhausted)").length > 0) {
        remainingActions.push(_("assistants ready"))
      }
      if (remainingActions.length > 0) {
        return _('Are you sure you want to pass? You still have ') + remainingActions.join(_(" and ")) + ". " + _("After passing, you will take no more actions for the rest of the round.");
      }
      return null;
    },
    pass: function() {
      var confirmString = this.passConfirmString();
      if (confirmString) {
        this.confirmationDialog( confirmString, dojo.hitch(
          this, function() {
            this.ajaxcall("/arnak/arnak/pass.html", {
              lock: true
            }, this, function(result) {});
          } )
        );
      }
      else {
        this.ajaxcall("/arnak/arnak/pass.html", {
          lock: true
        }, this, function(result) {});
      }
    },
    confirmKeep: function() {
      this.ajaxcall("/arnak/arnak/confirmKeep.html", {
        cards: btoa(JSON.stringify(this.stateArgs.get().keepSelection)),
        lock: true
      }, this, function(result) {});
    },
    cancelEarring: function() {
      this.ajaxcall("/arnak/arnak/cancelEarring.html", {
        lock: true
      }, this, function(result) {});
    },
    choosePass: function() {
      var confirmString = this.passConfirmString(true);
      var stateArgs = this.stateArgs.get();
      if (confirmString) {
        this.confirmationDialog( confirmString, dojo.hitch(
          this, function() {
            this.ajaxcall("/arnak/arnak/playCard.html", {
              cardId: stateArgs.card.id,
              arg: btoa("pass"),
              lock: true
            }, this, function(result) {});
          } )
        );
      }
      else {
        this.ajaxcall("/arnak/arnak/playCard.html", {
          cardId: stateArgs.card.id,
          arg: btoa("pass"),
          lock: true
        }, this, function(result) {});
      }
    },
    chooseNotPass: function() {
      this.ajaxcall("/arnak/arnak/playCard.html", {
        cardId: this.stateArgs.get().card.id,
        lock: true
      }, this, function(result) {});
    },
    skipArt: function() {
      this.ajaxcall("/arnak/arnak/skipArt.html", {
        lock: true
      }, this, function(result) {});
    },
    undo: function() {
      this.ajaxcall("/arnak/arnak/undo.html", {
        lock: true
      }, this, function(result) {});
    },
    highlightTurn: function(toHighlight, arg) {
      var elements;
      if (!this.isCurrentPlayerActive()) {
        return;
      }

      switch(toHighlight) {
        case "special":
          switch(arg) {
            case "assistant-silver":
              elements = dojo.query(".arnak-board .assistant:not(.position-special1)");
              elements.addClass("selectable");
              break;
            case "assistant-gold":
              elements = dojo.query(".camp-" + this.player_id + " .assistant :not(.gold)");
              break;
            case "assistant-special":
              elements = dojo.query(".arnak-board .assistant:is(.position-special1, .position-special2, .position-special3, .position-special4) .assistant-inner");
              break;
            case "exile":
              if (this.gamedatas.gamestate.name != "mayExile")
                this.setClientState("mayExile");
              break;
            case "free-art":
              elements = dojo.query(".card.supply[data-cardtype='art']");
              break;
            case "guard":
            var color = this.playerColor(this.player_id);
            for (var candidate of dojo.query(".guardian-wrap")) {
              var pos = candidate.parentNode.dataset.position;
              if (dojo.query(`.meeple.onboard.${color}[data-position=${pos}]`).length > 0) {
                candidate.classList.add("highlight-turn");
              }
            }
            break;
            case "assistant-refresh":
            dojo.query(".camp-" + this.player_id + " .assistant").addClass("highlight-turn");
            break;
          };
          break;
        case "token":
          elements = dojo.query(`.research-box[data-research_id=${arg}] .research-bonus`);
          break;
        case "statue":
          if (this.gamedatas.gamestate.name != "mayExile")
            this.setClientState("mayExile");
          break;
      }
      if (elements) {
        elements.addClass("highlight-turn");
      }
    },
    togglePlayerAid: function() {
      dojo.toggleClass(dojo.byId("playeraid"), "visible");
    },

    /* @Override */
    showMessage(msg, type) {

      try {
        var parsed = JSON.parse(msg.replace(/&quot;/g, '"'));
        this.travelNeeded = parsed;
        try {
          for (var state of Object.keys(parsed)) {
            if (state == "discard") {
              this.setClientState("guardDiscard", {descriptionmyturn: _("Select a card to discard"), args: this.stateArgs.get()});
              dojo.query(".hand.card").addClass("discardable");
            }
            else if (state == "travel")  {
              this.stateArgs.set({resources: parsed.travel.resources, options: parsed.travel.options});
              this.setClientState("payTravel", {descriptionmyturn: _("Pay travel: ") + "<div class='travel-costs'></div>", args: this.stateArgs.get()});
              var travelCostsDiv = dojo.query(".travel-costs")[0];
              for (var i = 0; i < parsed.travel.discount.length; ++i)
                dojo.place(dojo.create("div", {class: "travel-icon icon discount " + parsed.travel.discount[i]}), travelCostsDiv);
              for (var i = 0; i < parsed.travel.current.length; ++i)
                dojo.place(dojo.create("div", {class: "travel-icon icon " + parsed.travel.current[i]}), travelCostsDiv);
              if (parsed.travel.current.length + parsed.travel.discount.length > 0)
                dojo.place("<div class='arrow'>➞</div>", travelCostsDiv);
              for (var i = 0; i < parsed.travel.requiered.length; ++i)
                dojo.place(dojo.create("div", {class: "travel-icon icon " + parsed.travel.requiered[i]}), travelCostsDiv);
            }
            else if (state == "mixedCost")  {
              this.stateArgs.set({mixedCost: parsed.mixedCost});
              this.setClientState("mixedPayment", {descriptionmyturn: _("Choose how to pay"), args: this.stateArgs.get()});
            }
            else {
              this.__proto__.__proto__.showMessage.call(this, msg, type);
              break;
            }
          }
        }
        catch {
          //User tried to call forbidden clientState, exemple boot assistant during travel
        }
      }
      catch {
        this.__proto__.__proto__.showMessage.call(this, msg, type);
      }
    },
    onEnteringState: function( stateName, args )
    {
      console.log(stateName);
      this.stateArgs = StateArgs(args.args);
      dojo.query(".highlight-turn").removeClass("highlight-turn");
      dojo.query(".idol-highlight").removeClass("idol-highlight");
      switch(stateName) {
        case "mustDiscard": case "mustDiscardFree": case "discardForCard": case "mayDiscard":
          dojo.query(".camp-" + this.getActivePlayerId() + " .hand.card").addClass("discardable");
          break;
        case "idolExile": case "researchExile": case "assExile": case "guardExile": case "exileForCard": case "mayExile": case "hairpinExile": case "selectKnife": case "selectCrossbow":
          dojo.query(".camp-" + this.getActivePlayerId() + " :is(.hand.card, .play.card)").addClass("exilable");
          if (stateName == "selectCrossbow")
            this.updateCrossbowButton();
          break;
        case "idolRefresh":
          dojo.query(".camp-" + this.getActivePlayerId() + " .assistant").addClass("highlight-turn");
          break;
        case "researchBonus":
          dojo.query(".research-box").addClass("unselectable");
          dojo.query(".research-bonus").addClass("selectable");
          if (args.args._private) {
            if( args.args._private.tokens_left) {
               this.revealTokens(args.args._private.tokens_left);
            }
            if (args.args._private.special_assistants) {
              this.specialAssistants(args.args._private.special_assistants);
            }
          }
          for (var r of Object.keys(args.args)) {
            this.highlightTurn(r, args.args[r]);
          }
          break;
        case "artWaitArgs":
          this.stateArgs.set({card : {id: +args.args.id, type: "art", num: +args.args.num}});
          this.artClientState(args.args.num);
          break;
        case "selectCardSite":
          var card = args.args.card;
          var selected = args.args.selectedSites.selected;
          switch (this.material.cards[card.type][card.num].varname) {
            case "Artifact_Star_Charts":
              var sites = dojo.query(".location-wrap.basic");
              for (var site of sites) {
                if (selected.length == 0 || dojo.attr(site,"data-position") != selected[0]) {
                  site.classList.add("highlight-turn");
                }
              }
              break;
            case "Artifact_Waystones":
              var sites = dojo.query(".location-wrap.small");
              if (selected.length == 1) {
                for (var site of sites) {
                  if (dojo.attr(site,"data-position") != selected[0]) {
                    site.classList.add("highlight-turn");
                  }
                }
              }
              else {
                for (var site of sites) {
                  var position = dojo.attr(site,"data-position");
                  if (position == selected[0] || position == selected[1]) {
                    site.classList.add("highlight-turn");
                  }
                }
              }
              break;
          }
          break;
        case "artDone":
          dojo.query(".blueSelection").removeClass("blueSelection");
          dojo.query(".active").removeClass("active");
          break;
        case "afterMain":
          var tokens = dojo.query(".research-box[data-research_id=14] *");
          tokens.style("left", "");
          tokens.addClass("reward-hidden");
          dojo.query(".selected").removeClass("selected");
          dojo.query(".active").removeClass("active");
          dojo.query(".blueSelection").removeClass("blueSelection");

          if (this.bga.userPreferences.get(102) == 1 && this.isCurrentPlayerActive() && Object.values(this.gamedatas.players).filter(a => !a.passed).length > 1) {
            this.endTurn();
          }
          break;
        case "nextRound":
          dojo.query(".selected").removeClass("selected");
          break;
        case "decideKeep":
          this.stateArgs.set({keepSelection: []});
          break;
        case "scoring": case "gameEnd":
          dojo.query(".active").removeClass("active");
          this.addScoringTable();
          if (Object.values(this.gamedatas.players)[0].score) {
            this.updateScore();
          }
          break;
        case "artSelectDiscard":
          this.makeDiscards(args.args.cards);
          break;
        case "evalPlane":
          dojo.query(".card.supply[data-cardtype='item']").addClass("highlight-turn");
          break;
        case "buyItem":
          dojo.query(".card.supply[data-cardtype='item']").addClass("highlight-turn");
          break;
        case "buyArt":
          dojo.query(".card.supply[data-cardtype='art']").addClass("highlight-turn");
          break;
        case "artActivateAss":
          if (args.args.players) {
            dojo.query(".player-camp .assistant").addClass("selectable highlight-turn")
          }
          else {
            dojo.query(".arnak-board .assistant:not(.position-special1)").addClass("selectable highlight-turn");
          }
          break;
        case "getBoonBack":
          if(this.isCurrentPlayerActive()) {
            this.boonsBeingShown[this.player_id] = clearTimeout(this.boonsBeingShown);
            this.updatePlayerGuards(this.player_id);
          }
          break;
      }
    },
    onLeavingState: function( stateName )
    {
      switch(stateName) {
        case "mustDiscard": case "mustDiscardFree": case "discardForCard": case "mayDiscard":
          dojo.query(".discardable").removeClass("discardable");
          break;
        case "idolExile": case "researchExile": case "assExile": case "guardExile": case "exileForCard": case "mayExile": case "hairpinExile": case "selectKnife": case "selectCrossbow":
          dojo.query(".exilable").removeClass("exilable");
          break;
        case "payTravel":
          dojo.query(".discardable").removeClass("discardable");
          //dojo.query(".selected").removeClass("selected");
          break;
        case "researchBonus":
          dojo.query(".research-box").removeClass("unselectable");

          dojo.query(".research-bonus").removeClass("selectable");
          dojo.query(".arnak-board .assistant").removeClass("selectable");
          break;
        case "evalLocation": case "payTravel":
          dojo.query(".location.selected, .site-box").removeClass("selected");
          break;
        case "artSelectDiscard":
          dojo.destroy(dojo.query(".discarded-cards")[0]);
          break;
        case "getBoonBack":
          setTimeout(() => {
            this.updatePlayerGuards(this.player_id);
          }, 0);
          break;
        case 'dummmy':
          break;
      }
      this.stateArgs.clear();
    },
    onUpdateActionButtons: function( stateName, args )
    {
      //this.addActionButton("button_playeraid", _("Display player aid"), 'togglePlayerAid');
      if(this.isCurrentPlayerActive()) {
        if (this.on_client_state) {
          this.addActionButton("button_cancel", _("Cancel"), 'cancelClientstate', null, false, "gray");
        }
        this.addActionButton('button_undo', _("Undo"), "undo", null, false, "gray");
        var coinIcon = "<div class='icon coins'></div>";
        var compassIcon = "<div class='icon compass'></div>";
        var tabletIcon = "<div class='icon tablet'></div>";
        var arrowheadIcon = "<div class='icon arrowhead'></div>";
        var jewelIcon = "<div class='icon jewel'></div>";
        var planeIcon = "<div class='icon plane'></div>";
        var arrow = "<div class='arrow'>➞</div>"
        switch(stateName) {
          case 'selectAction':
            this.addActionButton( 'button_pass', _('Pass'), 'pass', null, false, "red");
            break;
          case 'afterMain':
            this.addActionButton( 'button_endturn', _('End turn'), 'endTurn', null, true);
            break;
          case 'payTravel':
            if (args.options.length > 0) {
              for (var i = 0; i < args.options.length ; i++) {
                var icons = "";
                for (var icon = 0; icon < args.options[i].length; icon++)
                  icons += "<div class='icon " + args.options[i][icon] + "'></div>";
                this.addActionButton("travel_option_" + i, _("Pay with") + icons, this.travelOptionFn(i), null, false, "blue");
              }
            }
            else {
              for (var travelType of this.travelResources()) {
                if (this.gamedatas.players[this.player_id].resources[travelType] > 0) {
                  var enabled = args.resources[travelType] > 0;
                  var callback = enabled ? this.playerTravelIconFn(travelType) : () => {};
                  this.addActionButton("button_" + travelType + "_" + i, "<div class='icon " + travelType + "'></div>", callback, null, false, enabled ? "blue" : "gray");
                }
              }
              var planeCost = this.gamedatas.players[this.player_id].effects.includes("the-golden-wing") ? 1 : 2;
              var enabledPlane = args.resources["coins"] >= planeCost;
              var coinIcons = "";
              for (var i = 0; i < planeCost; i++)
                coinIcons += coinIcon;
              this.addActionButton("button_buy_plane", coinIcons + arrow + planeIcon, (evt) => {if(enabledPlane) this.buyPlane(evt);}, null, false, enabledPlane ? "blue" : "gray");
            }
            break;
          case 'mayTravel':
          case 'mustTravel':
            this.addActionButton("button_cancel_travel", _("I don't want to travel"), 'cancelTravel');
            break;
          case "idolExile": case "researchExile": case "assExile":  case "exileForCard": case "mayExile": case "hairpinExile":
            this.addActionButton("button_cancel_exile", _("I don't want to exile anything"), 'cancelExile');
            break;
          case 'choosePass':
            var buttonText = "";
            var card = args.card;
            var varname = this.material.cards[card.type][card.num].varname;
            if (varname == "Item_Watch" || varname == "Item_Chronometer")
              buttonText = _("Use as free action");
            else if (varname == "Artifact_Sundial")
              buttonText = _("Use as main action");
            this.addActionButton("button_choose_pass", _("Use to pass"), 'choosePass', null, false, "red");
            this.addActionButton("button_choose_notpass", buttonText, 'chooseNotPass');
            break;
          case 'evalPlane':
            var icons = "";
            var resIcons = {coins: coinIcon, compass: compassIcon};
            for (var res in args) {
              for (var i = 0; i < args[res]; i++) {
                icons += resIcons[res];
              }
            }
            this.addActionButton("button_plane_compass", _("Get ") + icons + _(" instead"), 'planeCompass');
            break;
          case 'waitIdolSlot':
            this.addActionButton("button_uncover_idol", _("Move one idol back"), this.uncoverFn(true));
            this.addActionButton("button_skip_uncover", _("Skip effect"), this.uncoverFn(false));
            break;
          case 'idolUpgrade': case 'researchUpgrade': case "assUpgrade": case "guardUpgrade": case 'cardUpgrade': case 'AskResourceUpgrade':
            this.addActionButton("button_upgrade_1", tabletIcon + arrow + arrowheadIcon, this.upgradeFn(1));
            this.addActionButton("button_upgrade_2", arrowheadIcon + arrow + jewelIcon, this.upgradeFn(2));
            this.addActionButton("button_upgrade_cancel", _("I don't want to trade"), this.upgradeFn(0));
            break;
          case "assJewelArrowhead":
            this.addActionButton("button_arrowhead", arrowheadIcon, 'getArrowhead');
            this.addActionButton("button_jewel", jewelIcon, 'getJewel');
            break;
          case "selectCardAmt":
            for (var cardAmt = 1; cardAmt <= args.maxAmt; ++cardAmt) {
              this.addActionButton("button_draw_" + cardAmt, _("Draw ") + cardAmt, 'selectCardAmt' + cardAmt);
            }
            break;
          case "artEarringSelectTopdeck":
            this.addActionButton("button_earring_cancel", _("I don't want to put anything to the deck"), 'cancelEarring');
            break;
          case "mayDiscard":
            this.addActionButton("button_cancelDiscard", _("I don't want to discard (lose 1 jewel)"), 'cancelDiscard');
            break;
          case "selectResearchDiscount":
            this.addActionButton("button_2tablet", tabletIcon + tabletIcon, 'discountResearchTablet');
            this.addActionButton("button_arrowhead", arrowheadIcon, 'discountResearchArrowhead');
            break;
          case "selectKnife":
            this.addActionButton("button_knife_coins", coinIcon, 'knifeBonus_coins');
            this.addActionButton("button_knife_tablet", tabletIcon, 'knifeBonus_tablet');
            this.addActionButton("button_knife_compass", compassIcon, 'knifeBonus_compass');
            break;
          case "selectCrossbow":
            this.addActionButton("button_crossbow_compass", "<span></span>" + compassIcon + compassIcon + compassIcon, 'crossbow_confirm');
            break;
          case "decideKeep":
            this.addActionButton("button_confirm_keep", _("Confirm"), "confirmKeep");
            dojo.destroy("button_undo");
            break;
          case "buyArt":
            this.addActionButton("cancel_buy", _("Don't buy Artifact"), "cancelBuy");
            dojo.destroy("button_undo");
            break;
          case "buyItem":
            this.addActionButton("cancel_buy", _("Don't buy Item"), "cancelBuy");
            dojo.destroy("button_undo");
            break;
          case "payArtExtra":
            if( args.cost == "compass" )
              this.addActionButton("button_artifact_extra_cost", compassIcon, 'guidingSkull_compass');
            else
              this.addActionButton("button_artifact_extra_cost", coinIcon, 'starChart_coin');
            break;
          case "getFearBack":
            this.addActionButton("get_fear", _("Get Fear back"), this.answerBoolFn(true));
            this.addActionButton("dont_get_fear_back", _("Do not get Fear back"), this.answerBoolFn(false));
            break;
          case "discardBoon":
            this.addActionButton("dont_dicard_boon", _("Do not discard Boon"), this.noBoonFn());
            break;
          case "getBoonBack":
            this.addActionButton("dont_get_boon_back", _("Do not get Boon back"), this.noBoonFn());
            break;
          case "exileForGoldAss":
            this.addActionButton("exile_card", _("Exile Card"), this.answerBoolFn(true));
            this.addActionButton("dont_exile_card", _("Do not Exile Card"), this.answerBoolFn(false));
          break;
          case "mixedPayment":
            var mixedCost = args.mixedCost;
            for (var compassPart = 0; compassPart < (mixedCost.cost + 1); compassPart++) {
              var icons = "";
              for (var icon = 0; icon < mixedCost.cost; icon++)
                icons += (icon < (mixedCost.cost - compassPart)) ? coinIcon : compassIcon;
              this.addActionButton("mixed_cost_" + compassPart, icons, this.payMixed(mixedCost.cardId, mixedCost.cost - compassPart, compassPart, mixedCost.activation));
            }
            break;
          case "metalDetector":
            this.addActionButton("gain_coins", _("Get ") + coinIcon + coinIcon + coinIcon + _(" instead"), this.metalDetectorFn({coins: true}));
            break;
          case "thermometer":
            var numCardsInPlay = this.play.size();
            this.addActionButton("draw_card", _("Draw card"), this.thermometerFn("card"));
            if (numCardsInPlay >= 3)
              this.addActionButton("upgrade_single_compass", _("Upgrade and gain ") + compassIcon, this.thermometerFn("upgrade", 1));
            if (numCardsInPlay >= 8)
              this.addActionButton("upgrade_double_compass", _("Upgrade and gain ") + compassIcon + compassIcon, this.thermometerFn("upgrade", 2));
            break;
        }
        if (this.last_server_state.name == "artWaitArgs" && !["exileForCard", "cardUpgrade"].includes(stateName)) {
          this.addActionButton("button_skip_art", _("Skip artifact effect"), "skipArt", null, false, "red");
        }
      }
    },
    changeLayout(name) {
      this.forceLayout = name;
      dojo.query(".layout-selected").removeClass("layout-selected");
      dojo.query(".layout-" + name).addClass("layout-selected")
      this.onScreenWidthChange();
    },
    layoutTwocol() {
      this.changeLayout("twoCol");
    },
    layoutAuto() {
      this.changeLayout("auto");
    },
    layoutOnecol() {
      this.changeLayout("oneCol");
    },
    endturnAuto() {
      var newVal = this.bga.userPreferences.get(102) == 1 ? 2 : 1;
      this.bga.userPreferences.set(102, newVal);
    },
    preferenceChanged(pref_id, value) {
      switch (pref_id) {
        case 102:
          var endTurnCheckbox = dojo.query(".endturn-auto-button")[0];
          if (endTurnCheckbox)
            dojo.attr(endTurnCheckbox, 'checked', value == 1);
          break;
      }
    },
    onScreenWidthChange() {
      var viewWidth = dojo.query(".arnak-wrap")[0].offsetWidth;
      viewWidth = Math.min(viewWidth, 1600);
      var board = dojo.query(".arnak-board")[0];
      var twoCols = viewWidth > 700;
      if (this.forceLayout == "twoCol") {
        twoCols = true;
      }
      if (this.forceLayout == "oneCol") {
        twoCols = false;
      }
      var baseW = 720;
      var boardH = 1023;

      var targetW = viewWidth / (twoCols ? 2 : 1);
      var ratio = Math.min(1, targetW / baseW - 0.01);

      board.style.transform = "scale(" + ratio + ")";
      var horizMargin = (baseW) /2 * (1-ratio);
      board.style.marginLeft = board.style.marginRight = -horizMargin + "px";

      var vertMargin = (boardH) / 2 * (1-ratio);
      board.style.marginTop = board.style.marginBottom = -vertMargin + "px";

      for (var p of Object.keys(this.gamedatas.players)) {
        var playerArea = dojo.query(".area-" + p)[0];
        if (!playerArea) {
          continue;
        }
        playerArea.style.transform = "scale(" + ratio + ")";
        playerArea.style.marginLeft = playerArea.style.marginRight = -horizMargin + "px";
        var s = getComputedStyle(playerArea);
        var h = 0 + parseInt(s.height) + parseInt(s.paddingTop) + parseInt(s.paddingBottom);
        var vertMargin = (h) / 2 * (1-ratio);
        playerArea.style.marginTop = playerArea.style.marginBottom = -vertMargin + "px";
      }
    },

    /* @Override */
    format_string_recursive : function(log, args) {
      try {
        if (log && args && !args.processed) {
          args.processed = true;

          var prefix = "";
          var sufix = "";
          if (args.cardType) {
            prefix = "<div class='notif-inner-tooltip' data-type='" + args.cardType + "' data-num='" + args.cardNum + "'>";
            //////////////////////////////
            //Deprecated, keeping for old notifications, launched by previous version games
            //to be removed when those old games all ended
            if ( args.cardType == "fundcar" ||
                 args.cardType == "fundship" ||
                 args.cardType == "explorecar" ||
                 args.cardType == "exploreship" ||
                 args.cardType == "fear" ) {
              prefix = "<div class='notif-inner-tooltip' data-type='basic' data-num='" + args.cardType + "'>";
            }
            //////////////////////////////
            sufix = "</div>";
          }
          this.updateNotificationTooltips();
        }
      } catch (e) {
        console.error(log, args, 'Exception thrown', e.stack);
      }

      return prefix + this.inherited(arguments) + sufix;
    },
    updateNotificationTooltips() {
      var logMessages = dojo.query("#logs .log");
      for (var i = 0; i < Math.min(logMessages.length, 30); ++i) {
        var message = logMessages[i];
        var inner;
        if (inner = dojo.query(".notif-inner-tooltip", message)[0]) {
          this.addTooltipHtml(message.id, this.tooltips.card(inner.dataset.type, inner.dataset.num), this.tooltipDelay);
        }
      }
    },
    setupNotifications: function()
    {
      dojo.subscribe("moveCard", this, "notif_moveCard");
      dojo.subscribe("playerMoveCard", this, "notif_playerMoveCard");
      dojo.subscribe("moveCards", this, "notif_moveCards");

      dojo.subscribe("gainRes", this, "notif_gainRes");
      dojo.subscribe("moveIdol", this, "notif_moveIdol");
      dojo.subscribe("pass", this, "notif_pass");
      dojo.subscribe("nextRound", this, "notif_nextRound");
      dojo.subscribe("shufflePlay", this, "notif_shufflePlay");
      dojo.subscribe("moveStaff", this, "notif_moveStaff");
      dojo.subscribe("outOfCards", this, "notif_outOfCards");
      dojo.subscribe("returnWorkers", this, "notif_returnWorkers");
      dojo.subscribe("moveWorker", this, "notif_moveWorker");
      dojo.subscribe("guardMove", this, "notif_guardMove");
      dojo.subscribe("discoverLocation", this, "notif_discoverLocation");
      dojo.subscribe("swapSites", this, "notif_swapSites");
      dojo.subscribe("siteReveal", this, "notif_siteReveal");
      dojo.subscribe("idolGain", this, "notif_idolGain");
      dojo.subscribe("overcomeGuard", this, "notif_overcomeGuardian");
      dojo.subscribe("useGuard", this, "notif_useGuard");
      dojo.subscribe("research", this, "notif_research");
      dojo.subscribe("feathers", this, "notif_feathers");
      dojo.subscribe("getTempleTile", this, "notif_getTempleTile");
      dojo.subscribe("removeResearchToken", this, "notif_removeResearchToken");
      dojo.subscribe("useAssistant", this, "notif_useAssistant");
      dojo.subscribe("getAssistant", this, "notif_getAssistant");
      dojo.subscribe("returnAss", this, "notif_returnAssistant");
      dojo.subscribe("upgradeAss", this, "notif_upgradeAss");
      dojo.subscribe("effect", this, "notif_effect");
      dojo.subscribe("resetAllEffects", this, "notif_resetAllEffects");
      dojo.subscribe("passStartMarker", this, "notif_passStartMarker");
      dojo.subscribe("endTurn", this, "notif_endTurn");
      dojo.subscribe("deckDisplay", this, "notif_deckDisplay");
      dojo.subscribe("score", this, "notif_score");
      dojo.subscribe("taupe", this, "notif_taupe");

      this.notifqueue.setSynchronous("moveCard", 800);

      this.notifqueue.setSynchronous("returnAss",1000);
      this.notifqueue.setSynchronous("getAssistant",100);
      this.notifqueue.setSynchronous("gainRes", 500);
      this.notifqueue.setSynchronous("score", 2000);
      this.notifqueue.setSynchronous("moveWorker", 800);

      this.notifqueue.setSynchronous("shufflePlay", 1000);
      this.notifqueue.setSynchronous("passStartMarker", 500);

      this.notifqueue.setSynchronous("startScoring", 2000);
    },
    getPlace: function(place, playerId, type) {
      if (place == 'play')
        return this.plays[playerId];
      else if(place == 'hand')
        return this.hands[playerId];
      else if(place == 'earring' && playerId == this.player_id)
        return this.earring;
      else if(place == 'supply' && type == "art")
        return this.artSupply;
      else if(place == 'supply'&& type == "item")
        return this.itemSupply;
      else if(place == 'deck' && playerId)
        return this.decks[playerId];
      else if(place == 'deck' && !playerId && type == "art")
        return this.artDeck;
      else if(place == 'deck' && !playerId && type == "item")
        return this.itemDeck;
      else if(place == 'discard' && type == "art")
        return this.artExile;
      else if(place == 'discard' && type == "item")
        return this.itemExile;
      else if(place == 'keep' && playerId == this.player_id)
        return this.keep;
      else
        return this.remover;
    },
    notif_moveCard: function(notif) {
      var sourcePlace = this.getPlace(notif.args.source, notif.args.srcPlayerId, notif.args.cardType);
      var destinationPlace = this.getPlace(notif.args.destination, notif.args.dstPlayerId, notif.args.cardType);

      var card = sourcePlace.remove(notif.args.cardId, notif.args.top);
      if (!card) {
        card = {id: notif.args.cardId, type: notif.args.cardType, num: notif.args.cardNum};
        if ((notif.args.source == 'hand' || notif.args.source == 'earring') && notif.args.destination == 'play')
          card.justPlayed = true;
      }
      else
        card.moveFrom = notif.args.source;

      if (card.type == "back") {
        card.id = notif.args.cardId;
        card.type = notif.args.cardType;
        card.num = notif.args.cardNum;
      }

      if (notif.args.source == 'hand' && notif.args.destination == 'play')
        //Hack so that free items played (watch, chronometer) reset their client state
        this.restoreServerGameState();

      destinationPlace.add(card, notif.args.top);

      if (notif.args.dstPlayerId)
        this.updatePlayerCards(notif.args.dstPlayerId);
      else if (notif.args.srcPlayerId)
        this.updatePlayerCards(notif.args.srcPlayerId);
      else if(notif.args.source == 'deck' || notif.args.destination == 'deck')
        this.updateSupply();
    },
    notif_playerMoveCard: function(notif) {
      if (notif.args.dstPlayerId != this.player_id)
        this.notif_moveCard(notif);
    },
    notif_moveCards: function(notif) {
      var sourcePlace = this.getPlace(notif.args.source, notif.args.playerId);
      var destinationPlace = this.getPlace(notif.args.destination, notif.args.playerId);
      for (var c of JSON.parse(notif.args.cards)) {
        var card = sourcePlace.remove(c.id);
        if (!card)
          card = c;
        else
          card.moveFrom = notif.args.source;

        if (card.type == "back") {
          card.id = c.id;
          card.type = c.type;
          card.num = c.num;
        }

        destinationPlace.add(card);
      }

      sourcePlace.foreach((card)=>{
        this.remover.add(card);
      });
      sourcePlace.clear();

      this.updatePlayerCards(notif.args.playerId);
    },
    notif_gainRes: function(notif) {
      var args = notif.args;
      this.gamedatas.players[args.player_id].resources[args.resName] += args.amt;
      this.updateResource(args.player_id, args.resName);

      var resIdol = args.resName == "idol" || args.resName == "idol_slot";
      if (resIdol)
        this.updateIdols(args.player_id);

      var s = JSON.parse(args.source);
      if (s && !resIdol) {
        var toId = this.bga.playerPanels.getElement(args.player_id).parentNode.id;
        var fromId;
        switch(s.component) {
          case "card":
            fromId = "card-" + s.arg;
            break;
          case "site":
            fromId = "site-" + s.size + "-" + s.num;
            break;
          case "guardian":
            fromId = "guardian-" + s.num;
            break;
          case "sitebox":
            fromId = "site-box-" + s.id;
            break;
          case "research":
            fromId = "research-box-" + s.id;
            break;
          case "assistant":
            fromId = "assistant-" + s.num;
            break;
          case "idol":
            fromId = "idol-bonus-" + s.type + "-" + args.player_id;
            break;
          case "temple":
            fromId = "temple-tile-wrap-" + s.num;
            break;
        }

        if (args.amt < 0) {
          [toId, fromId] = [fromId, toId];
          args.amt = -args.amt;
        }
        var resDiv = "<div class='fly-res icon " + args.resName + "'></div>";
        for (var t = 0; t < args.amt; ++t) {
          setTimeout(function(thisArg) {
            if (!dojo.byId(toId) || !dojo.byId(fromId)) {
              return;
            }
            thisArg.slideTemporaryObject(resDiv, "left-side-wrapper", fromId, toId);
          }, t * 100, this)
        }
      }
    },
    notif_moveIdol: function(notif) {
      var args = notif.args;
      var playerId = args.player_id;
      for(var resName of ["idol", "idol_slot"]) {
        this.gamedatas.players[playerId].resources[resName] += args.amt;
        this.updateResource(playerId, resName);
      }
      if (args.amt >= 0) {
        for (var i = 0; i < Math.abs(args.amt); i++) {
          if (this.slotted[playerId].length > 0)
            this.idols[playerId].unshift(this.slotted[playerId].pop());
        }
      }
      else {
        for (var i = 0; i < Math.abs(args.amt); i++) {
          if (this.idols[playerId].length > 0)
            this.slotted[playerId].push(this.idols[playerId].shift());
        }
      }
      this.updateIdols(playerId);
    },
    notif_pass: function(notif) {
      this.playerPass(notif.args.player_id, notif.args.pass);
    },
    notif_moveWorker: function(notif) {
      dojo.query(".site-box.selected, .location.selected").removeClass("selected");
      var a = notif.args;
      var color = this.playerColor(a.playerId);
      if (a.siteFrom === null) {
        this.fadeOutAndDestroy(dojo.query(".counter-wrap .meeple:not(.onboard)", this.bga.playerPanels.getElement(a.playerId))[0]);
      }
      var meepleDiv = dojo.query(".camp-" + a.playerId + " .meeple:not(.onboard)")[0];
      if (a.siteFrom !== null) {
        meepleDiv = dojo.query(`.onboard.meeple[data-position=${a.siteFrom}][data-slot=${a.slotFrom}]`)[0];
      }
      var camp = dojo.query(".camp-" + a.playerId)[0];
      var board = dojo.query(".arnak-board")[0];
      var destination = a.siteTo === null ? camp : board;
      if (a.siteTo === null) {
        this.addOverviewMeeple(a.playerId);
      }

      if (a.siteFrom !== null) {
        var b1 = meepleDiv.getBoundingClientRect();
        var b2 = destination.getBoundingClientRect();
        var x = b1.x - b2.x;
        var y = b1.y - b2.y;

        var s = b2.width / destination.offsetWidth;
        x += (1-s) * (x) * (1/s);
        y += (1-s) * (y) * (1/s);

        meepleDiv.style.left = x + "px";
        meepleDiv.style.top = y + "px";
        meepleDiv.style.transform = "scale(0.2)";

        dojo.place(meepleDiv, destination);

        setTimeout(() => {
          if (a.siteTo !== null) {
            var workerPos = this.workerPosition(a.siteTo, a.slotTo);
            meepleDiv.style.left = workerPos.x + "px";
            meepleDiv.style.top = workerPos.y + "px";
          }
          else {
            dojo.removeAttr(meepleDiv, "style");
          }
        },0);
      }
      else {
        var b1 = camp.getBoundingClientRect();
        var b2 = destination.getBoundingClientRect();
        var x = b2.x - b1.x;
        var y = b2.y - b1.y;

        var s = b2.width / destination.offsetWidth;
        x += (1-s) * (x) * (1/s);
        y += (1-s) * (y) * (1/s);

        var workerPos = this.workerPosition(a.siteTo, a.slotTo);
        meepleDiv.style.left = x + workerPos.x + "px";
        meepleDiv.style.top = y + workerPos.y + "px";
        meepleDiv.style.transform = "scale(0.2)";

        setTimeout(() => {
          dojo.place(meepleDiv, destination);
          meepleDiv.style.left = workerPos.x + "px";
          meepleDiv.style.top = workerPos.y + "px";
          meepleDiv.style.transform = null;
        }, 1000);
      }

      if (a.siteTo !== null) {
        meepleDiv.dataset.position = a.siteTo;
        meepleDiv.dataset.slot = a.slotTo;
      }
      else {
        delete meepleDiv.dataset.position;
        delete meepleDiv.dataset.slot;
      }
      dojo.toggleClass(meepleDiv, "onboard", a.siteTo !== null)
    },
    notif_guardMove: function(notif) {
      var num = notif.args.guardNum;
      var to = notif.args.boardPosition;
      var guardDiv = dojo.query(`.guardian-wrap[data-num=${num}]`)[0];
      if (guardDiv) {
        var destination = dojo.query(`.location-wrap[data-position=${to}]`)[0];
        dojo.place(guardDiv, destination);
      }
      else {
        this.newGuard(to, num);
      }
      this.updateSiteTooltips();
    },
    notif_returnWorkers: function(notif) {
      var meeples = dojo.query(".meeple:not(.counter-wrap)");
      for (var meeple of meeples) {
        dojo.destroy(meeple);
      }
      this.makeMeeple([]);
    },
    notif_discoverLocation: function(notif) {
      var a = notif.args;
      this.newSite(a.locationSize, a.locationNum, a.boardPosition);
    },
    notif_swapSites: function(notif) {
      var a = notif.args;
      dojo.destroy(dojo.query(`.location-wrap[data-position=${a.firstPosition}] .location`)[0]);;
      dojo.destroy(dojo.query(`.location-wrap[data-position=${a.secondPosition}] .location`)[0]);
      this.newSite(a.firstSize, a.firstNum, a.firstPosition);
      this.newSite(a.secondSize, a.secondNum, a.secondPosition);
    },
    notif_siteReveal: function(notif) {
      var a = notif.args;
      this.newSite(a.size, a.num, {type: "card", id: a.cardNum});
    },
    notif_overcomeGuardian: function(notif) {
      var a = notif.args;
      var targetBoard = dojo.query(".camp-" + a.playerId)[0];
      var toDestroy = dojo.query(".guardian-wrap.guardian-" + a.guardNum)[0];
      this.gamedatas.players[a.playerId].resources.guardian += 1;
      this.updateResource(a.playerId, "guardian");
      this.gamedatas.players[a.playerId].boons.available.push(a.guardNum);
      this.gamedatas.players[a.playerId].guardian += 1;
      var format = (Object.keys(this.material.guardians[a.guardNum].boon)[0] == "travel")? "small" : "normal";
      var newDiv = this.boonDiv(a.guardNum, format, a.playerId);
      var targetB = dojo.position(targetBoard);

      var x = dojo.position(toDestroy).x - targetB.x;
      var y = dojo.position(toDestroy).y - targetB.y;
      var s = targetB.w / targetBoard.offsetWidth;
      x += (1-s) * (x) * (1/s);
      y += (1-s) * (y) * (1/s);
      newDiv.style.transform = "scale(0.26)";
      if (format == "small") {
        x += 85;
        y += 5.5;
      }
      else if(format == "normal") {
        x += 75.5;
        y += 5.5;
      }
      newDiv.style.left = x + "px";
      newDiv.style.top = y + "px";

      dojo.place(newDiv, targetBoard);

      setTimeout(() => {
        this.updatePlayerGuards(a.playerId);
      }, 1000);
      this.fadeOutAndDestroy(toDestroy, 800);
      setTimeout(() => {this.updateSiteTooltips()}, 1000);
      this.restoreServerGameState();

      dojo.query(".discardable").removeClass("discardable");
    },
    notif_useGuard: function(notif) {
      var a = notif.args;
      var boons = this.gamedatas.players[a.player_id].boons;
      var fromBoons = a.used ? boons.available : boons.used;
      var toBoons = a.used ? boons.used : boons.available;
      for (var i in fromBoons) {
        if (fromBoons[i] == a.guardNum) {
          fromBoons.splice(i, 1);
          break;
        }
      }
      toBoons.push(a.guardNum);
      this.updatePlayerGuards(a.player_id);
      this.restoreServerGameState();
    },
    notif_idolGain: function(notif) {
      var idols = dojo.query(`.arnak-board .idol[data-id=${notif.args.position}]`);
      for (var idol of idols) {
        dojo.destroy(idol);
      }
    },
    notif_nextRound: function(notif) {

    },
    notif_endTurn: function(notif) {
      this.updateSupply();
    },
    notif_shufflePlay: function(notif) {
      for (var p in this.gamedatas.players) {
        var areaDiv = dojo.query(".area-" + p)[0];
        this.plays[p].foreach((card) => {
          card.moveFrom = "play";
          this.decks[p].add(card, true);
        });
        this.plays[p].clear();
        this.updatePlayerCards(p);
      }
    },
    notif_useAssistant: function(notif) {
      dojo.query(".player-camp .assistant-" + notif.args.assNum).toggleClass("exhausted", notif.args.used);
      this.restoreServerGameState();
    },
    notif_getAssistant: function(notif) {
      var assDiv = dojo.query(".assistant[data-num=" + notif.args.assNum + "]")[0];
      var board = dojo.query(".arnak-board")[0];
      if (!assDiv) {
        assDiv = this.assistantDiv(notif.args.assNum, false, false);
        dojo.place(assDiv, board);
        this.setAssistantPosition(assDiv, "special1");
        dojo.connect(assDiv, "click", this, "assistantClick");
        this.addTooltipHtml(assDiv.id, this.tooltips.assistant(notif.args.assNum, false));
      }

      var targetBoard = dojo.query(".camp-" + notif.args.player_id)[0];
      var targetB = dojo.position(targetBoard);
      var x = dojo.position(assDiv).x - targetB.x;
      var y = dojo.position(assDiv).y - targetB.y;
      var s = targetB.w / targetBoard.offsetWidth;
      x += (1-s) * (x) * (1/s);
      y += (1-s) * (y) * (1/s);

      dojo.style(assDiv, "left", x + "px");
      dojo.style(assDiv, "top", y + "px");
      dojo.place(assDiv, targetBoard);

      var newAss = notif.args.revealedAss;
      if (newAss) {
        var revealedDiv = dojo.query(".assistant[data-num=" + newAss.num + "]")[0];
        if (!revealedDiv) {
          revealedDiv = this.assistantDiv(newAss.num, newAss.gold, newAss.ready);
          dojo.place(revealedDiv, board);
          dojo.connect(revealedDiv, "click", this, "assistantClick");
          this.addTooltipHtml(revealedDiv.id, this.tooltips.assistant(newAss.num, newAss.gold, notif.args.newHeight));
        }
        var pos = (notif.args.revealedStack == 4)?"special1":("stack" + notif.args.revealedStack);
        this.setAssistantPosition(revealedDiv, pos);
      }

      setTimeout(() => {
        dojo.removeAttr(assDiv, "style");
        this.setAssistantPosition(assDiv, "camp" + notif.args.playerSlot);
        for (var i = 2; i <= 4; ++i) {
          dojo.query(".assistant.position-special" + i).forEach(function(n) {dojo.destroy(n)});
        }
      }, 0);
    },
    notif_returnAssistant: function(notif) {
      var assDiv = dojo.query(".assistant[data-num=" + notif.args.num + "]")[0];

      var targetBoard = dojo.query(".camp-" + notif.args.player_id)[0];
      var targetDiv = dojo.query(".assistant.position-stack" + notif.args.slot)[0];
      var targetB = dojo.position(targetBoard);
      var x = dojo.position(targetDiv).x - targetB.x;
      var y = dojo.position(targetDiv).y - targetB.y;
      var s = targetB.w / targetBoard.offsetWidth;
      x += (1-s) * (x) * (1/s);
      y += (1-s) * (y) * (1/s);
      dojo.style(assDiv, "left", x + "px");
      dojo.style(assDiv, "top", y + "px");

      setTimeout(() => {
        dojo.removeAttr(assDiv, "style");
        var board = dojo.query(".arnak-board")[0];
        this.setAssistantPosition(assDiv, "stack" + notif.args.slot);
        dojo.place(assDiv, board);
      }, 1000);
    },
    notif_upgradeAss: function(notif) {
      var innerDiv = dojo.query(".assistant-inner.assistant-" + notif.args.assNum);
      innerDiv.toggleClass("gold gold-animate", notif.args.gold);
      var assDiv = dojo.query(".assistant[data-num=" + notif.args.assNum + "]")[0];
      this.addTooltipHtml(assDiv.id, this.tooltips.assistant(notif.args.assNum, notif.args.gold));
    },
    notif_effect: function(notif) {
      var playerEffects = this.gamedatas.players[notif.args.player_id].effects;
      if (!playerEffects.includes(notif.args.effect))
        playerEffects.push(notif.args.effect);
      this.updateEffects(notif.args.player_id);
    },
    notif_resetAllEffects: function(notif) {
      for (var playerId in this.gamedatas.players) {
        this.gamedatas.players[playerId].effects = [];
        this.updateEffects(playerId);
      }
    },
    setAssistantPosition: function(div, pos) {
      div.classList.forEach((c)=>{
        if(/^position-/.test(c))
          dojo.removeClass(div, c);
      });
      dojo.addClass(div, "position-" + pos);
    },
    notif_research: function(notif) {
      var a = notif.args;
      var playerResearch = this.gamedatas.players[a.player_id].research;
      playerResearch["research_" + a.type] = a.researchId;
      if (a.rank != null) {
        playerResearch.temple_rank = a.rank;
      }
      this.updateResearchTrack();
    },
    notif_feathers: function(notif) {
      var a = notif.args;
      var playerResearch = this.gamedatas.players[a.player_id].research;
      playerResearch.feathers += a.amt;
      this.updateResearchTrack();
    },
    notif_getTempleTile: function(notif) {
      var a = notif.args;
      this.gamedatas.temple_tile[a.id].amt -= 1;
      var tileDiv = dojo.query(".tile-pos-" + a.id)[0];
      var templeTileDiv = dojo.query(".temple-tile", tileDiv)[0];
      var numPickTile = templeTileDiv.dataset.num;
      var color = this.material.research.tiles[a.id].color;
      if (this.gamedatas.temple_tile[a.id].amt <= 0) {
        this.fadeOutAndDestroy(tileDiv);
      }
      else {
        dojo.destroy(templeTileDiv);
        var tileNum = this.templeTilePicker.pick(color);
        dojo.place(this.makeTempleTile(color, tileNum, a.id), tileDiv);
      }
      dojo.place(
      this.makeTempleTile(color, numPickTile),
      dojo.query(".temple-wrap", this.bga.playerPanels.getElement(a.player_id))[0]
      );
      this.updateTempleTooltips();
    },
    notif_removeResearchToken: function(notif) {
      var bonusDiv = dojo.query(`.research-bonus[data-id=${notif.args.tokenId}]`)[0];
      if (bonusDiv) {
        dojo.style(bonusDiv, "transition", "");
        this.fadeOutAndDestroy(bonusDiv);
        this.restoreServerGameState();
      }
    },
    notif_passStartMarker: function(notif) {
      dojo.place(dojo.byId("start-player"), dojo.query(".res-wrap", this.bga.playerPanels.getElement(notif.args.player_id))[0]);
    },
    notif_moveStaff: function(notif) {
      var staff = dojo.query(".staff-parent")[0];
      dojo.removeClass(staff, "round1 round2 round3 round4 round5");
      this.round = notif.args.roundNo;
      dojo.addClass(staff, "round" + this.round);
    },
    notif_outOfCards: function(notif) {
      this.updateSupply();
    },
    notif_deckDisplay: function(notif) {
      var a = notif.args;
      var cardWrap = dojo.create("div", {class: "deck-display-wrap", "data-id": a.player_id});
      dojo.place(cardWrap, dojo.query(".arnak-wrap")[0]);

      for (var c of a.cards) {
        var cardDiv = this.cardDiv(c, a.player_id);
        cardDiv.id += "-display";
        dojo.place(cardDiv, cardWrap);
        this.addTooltipHtml("card-" + c.id + "-display", this.tooltips.card(c.type, c.num), this.tooltipDelay);
      }
    },
    notif_score: function(notif) {
      var a = notif.args;
      var c = this.counters[a.player_id][a.category];
      if (c) {
        c.incValue(+a.score);
      }
      var cT = this.counters[a.player_id].total;
      if (cT) {
        cT.incValue(a.score);
      }
    },
    notif_taupe: function(notif) {
      console.log(notif.args);
    }
   });
});
