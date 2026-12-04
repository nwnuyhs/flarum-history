<?php

/*
 * This file is part of nwnuyhs/flarum-history.
 *
 * For detailed copyright and license information, please view the
 * LICENSE file that was distributed with this source code.
 */

namespace Nwnuyhs\History\Api;

use Flarum\Http\RequestUtil;
use Illuminate\Support\Arr;
use Laminas\Diactoros\Response\EmptyResponse;
use Nwnuyhs\History\History;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\RequestHandlerInterface;

/**
 * DELETE /api/history: clear the actor's history.
 * DELETE /api/history/{id}: take one discussion out of it.
 */
class ClearHistoryController implements RequestHandlerInterface
{
    public function __construct(private readonly History $history)
    {
    }

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        $actor = RequestUtil::getActor($request);
        $actor->assertRegistered();

        $id = Arr::get($request->getQueryParams(), 'id') ?? Arr::get((array) $request->getAttribute('routeParameters'), 'id');

        if ($id !== null && $id !== '') {
            $this->history->remove((int) $actor->id, (int) $id);
        } else {
            $this->history->clear((int) $actor->id);
        }

        return new EmptyResponse(204);
    }
}
