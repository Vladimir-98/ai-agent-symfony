<?php

declare(strict_types=1);

namespace App\LlmGateway\Llm;

use Psr\Cache\CacheItemPoolInterface;
use Psr\Cache\InvalidArgumentException;

/**
 * Отслеживает временную недоступность LLM-моделей.
 */
class ModelHealth
{
    private const int FAILURE_TTL = 60;

    public function __construct(
        private readonly CacheItemPoolInterface $cache,
    )
    {
    }

    /**
     * Доступна ли модель для нового запроса.
     *
     * @throws InvalidArgumentException
     */
    public function isCoolingDown(string $modelName): bool
    {
        return $this->cache->getItem($this->getCacheKey($modelName))->isHit();
    }

    /**
     * Помечает модель как временно недоступную.
     *
     * @throws InvalidArgumentException
     */
    public function coolDown(string $modelName, int $ttl = self::FAILURE_TTL): void
    {
        $item = $this->cache->getItem($this->getCacheKey($modelName));
        $item->set(true);
        $item->expiresAfter(max(1, $ttl));

        $this->cache->save($item);
    }

    /**
     * Сбрасывает статус недоступности модели.
     *
     * @throws InvalidArgumentException
     */
    public function reset(string $modelName): void
    {
        $this->cache->deleteItem($this->getCacheKey($modelName));
    }

    /**
     * Формирует уникальный ключ кеша для модели.
     */
    private function getCacheKey(string $modelName): string
    {
        return 'llm_health_' . hash('sha256', $modelName);
    }
}
