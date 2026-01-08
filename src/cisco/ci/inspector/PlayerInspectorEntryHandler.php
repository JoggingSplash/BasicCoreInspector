<?php

namespace cisco\ci\inspector;

use pocketmine\utils\AssumptionFailedError;
use pocketmine\world\Position;

final class PlayerInspectorEntryHandler
{

    /**
     * @var array<string, Position|bool|null>
     */
    protected array $players_with_inspector_mode = [];

    public function __construct() {

    }


    /**
     * @param string $player
     * @return void
     */
    public function add(string $player): void    {
        $this->players_with_inspector_mode[strtolower($player)] = true;
    }

    /**
     * @param string $player
     * @param Position $position
     * @return void
     */
    public function position(string $player, Position $position): void {
        $this->players_with_inspector_mode[strtolower($player)] = $position;
    }

    /**
     * @param string $player
     * @return void
     */
    public function remove(string $player): void{
        unset($this->players_with_inspector_mode[strtolower($player)]);
    }

    /**
     * @param string $player
     * @return bool
     */
    public function has(string $player): bool {
        $k = $this->players_with_inspector_mode[strtolower($player)] ?? null;
        return $k instanceof Position;
    }

    /**
     * @param string $player
     * @return bool
     */
    public function exist(string $player): bool {
        return isset($this->players_with_inspector_mode[strtolower($player)]);
    }

    /**
     * @param string $player
     * @return Position
     */
    public function get(string $player): Position {
        return $this->players_with_inspector_mode[strtolower($player)] ?? throw new AssumptionFailedError("Not expected to be null");
    }
}