<?php

namespace cisco\ci\utils;

use cisco\ci\action\BlockDataAction;
use cisco\ci\action\types\BlockDataActionBatch;
use cosmicpe\blockdata\BlockData;
use pocketmine\utils\AssumptionFailedError;


final class ActionUtils {

    private const MAX_ACTIONS_BATCH = 90;

    private function __construct(){
        // NOOP
    }


    /**
     * Wraps if possible into a batch the given BlockDataAction
     * @param BlockDataAction $new
     * @param BlockData|null $old
     * @return BlockDataAction
     */
    static public function wrapAction(BlockDataAction $new, ?BlockData $old): BlockDataAction {
        if(!$old instanceof BlockDataAction){
            return $new;
        }

        $batch = $old instanceof BlockDataActionBatch ? $old->getBlockDataBatch() : [];

        if(count($batch) > self::MAX_ACTIONS_BATCH){
            array_shift($batch);
        }

        return new BlockDataActionBatch(
            $old->getBlockDataActorIdentifier(),
            time(),
            array_merge(
                [$new],
                $batch
            )
        );
    }


    /**
     * @template TValue
     * @param TValue|null $value
     * @return TValue
     */
    static public function assumeNotNull(mixed $value): mixed {
        if($value === null){
            throw new AssumptionFailedError("Value must not be null");
        }
        return $value;
    }

    /**
     * @param int $second
     * @return string
     */
    static public function formatTimestamp(int $second): string    {
        $diff = time() - $second;

        $d = floor($diff / 86400);
        $diff %= 86400;

        $h = floor($diff / 3600);
        $diff %= 3600;

        $m = floor($diff / 60);
        $s = $diff % 60;

        $result = "{$m}m and {$s}s";

        if($h > 0){
            $result = "{$h}hs, " . $result;
        }

        if($d > 0){
            $result = "{$d}days " . $result;
        }

        return $result;
    }
}