<?php

namespace cisco\ci\inspector;

use pocketmine\player\Player;

final class PlayerInspectorEntryHandler
{

    /**
     * @var array<string, PlayerInspectorEntry>
     */
    protected array $players_with_inspector_mode = [];

    public function __construct() {

    }

    /**
     * @param Player $player
     * @return void
     */
    public function add(Player $player): void    {
        $this->players_with_inspector_mode[strtolower($player->getName())] = new PlayerInspectorEntry($player);
    }

    /**
     * @param string $player
     * @return void
     */
    public function remove(string $player): void{
        unset($this->players_with_inspector_mode[strtolower($player)]);
    }

    public function getEntry(Player|string $player): ?PlayerInspectorEntry {
        if($player instanceof Player){
            $player = $player->getName();
        }

        return $this->players_with_inspector_mode[strtolower($player)] ?? null;
    }
}