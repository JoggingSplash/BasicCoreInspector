<?php

namespace cisco\ci\action\types;

use cisco\ci\action\BlockDataAction;
use cisco\ci\action\BlockDataActionType;
use cosmicpe\blockdata\BlockData;
use pocketmine\nbt\tag\CompoundTag;
use pocketmine\nbt\tag\ListTag;

final class BlockDataActionBatch extends BlockDataAction implements \Countable {

    private const TAG_BLOCK_DATA_BATCH = "blockDataBatch"; //TAG_List

    /**
     * @param string $block_data_actor_identifier
     * @param int $block_data_timestamp
     * @param BlockDataAction[] $block_data_batch
     */
    public function __construct(string $block_data_actor_identifier, int $block_data_timestamp, protected array $block_data_batch){
        parent::__construct($block_data_actor_identifier, BlockDataActionType::ACTION_BATCH, $block_data_timestamp);

        // Sort the batch by timestamp
        usort($this->block_data_batch, function(BlockDataAction $a, BlockDataAction $b): int {
            return $b->getBlockDataTimestamp() <=> $a->getBlockDataTimestamp();
        });
    }

    public static function nbtDeserialize(CompoundTag $nbt): BlockData {
        $identifier = $nbt->getString(self::TAG_BLOCK_DATA_ACTOR_IDENTIFIER);
        $timestamp = $nbt->getLong(self::TAG_BLOCK_DATA_ACTION_TIMESTAMP);
        $batch = $nbt->getListTag(self::TAG_BLOCK_DATA_BATCH, CompoundTag::class);
        $actions = [];
        if($batch !== null){
            foreach($batch as $tag){
                $actions[] = BlockDataActionType::match($tag);
            }
        }
        return new self($identifier, $timestamp, $actions);
    }

    public function nbtSerialize(): CompoundTag{
        $tag = new ListTag();

        foreach($this->block_data_batch as $block_data_batch){
            $tag->push($block_data_batch->nbtSerialize());
        }

        return parent::nbtSerialize()
            ->setTag(self::TAG_BLOCK_DATA_BATCH, $tag);
    }

    /**
     * @return BlockDataAction[]
     */
    public function getBlockDataBatch(): array {
        return $this->block_data_batch;
    }

    /**
     * Paginated.
     * @return array
     */
    public function stringify(): array {
        return array_map(fn(BlockDataAction $action): string => $action->stringify(), $this->block_data_batch);
    }
    public function count(): int {
        return count($this->block_data_batch);
    }
}