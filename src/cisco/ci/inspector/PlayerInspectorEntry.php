<?php

namespace cisco\ci\inspector;

use pocketmine\block\Block;
use pocketmine\player\Player;
use pocketmine\world\Position;

final class PlayerInspectorEntry {

    private ?Position $position = null;
    private int $lastBlockSelectedId = 0;

    public function __construct(
        private Player $player
    ){

    }

    public function selectBlock(Block $block): void {
        $this->position = $block->getPosition();
        $this->lastBlockSelectedId = spl_object_id($block);
    }

    /**
     * @return int
     */
    public function getLastBlockSelectedId(): int
    {
        return $this->lastBlockSelectedId;
    }

    public function hasBlockSelected(): bool {
        return $this->position !== null;
    }

    /**
     * @return Position|null
     */
    public function getPosition(): ?Position {
        return $this->position;
    }

    /**
     * @return Player
     */
    public function getPlayer(): Player {
        return $this->player;
    }
}