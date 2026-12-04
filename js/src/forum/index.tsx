import app from 'flarum/forum/app';
import Extend from 'flarum/common/extenders';
import { extend as extendMethod } from 'flarum/common/extend';
import Button from 'flarum/common/components/Button';
import LinkButton from 'flarum/common/components/LinkButton';
import IndexSidebar from 'flarum/forum/components/IndexSidebar';
import DiscussionControls from 'flarum/forum/utils/DiscussionControls';
import type ItemList from 'flarum/common/utils/ItemList';
import type Discussion from 'flarum/common/models/Discussion';
import type Mithril from 'mithril';
import HistoryPage, { ROUTE, removeFromHistory } from './components/HistoryPage';

export { default as HistoryPage, ROUTE, removeFromHistory, isPaused } from './components/HistoryPage';

export const extend = [new Extend.Routes().add(ROUTE, '/history', HistoryPage)];

app.initializers.add('nwnuyhs-history', () => {
  // 浏览历史 in the side nav, under the bookmarks
  extendMethod(IndexSidebar.prototype, 'navItems', (items: ItemList<Mithril.Children>) => {
    if (!app.session.user) return;

    items.add(
      ROUTE,
      <LinkButton href={app.route(ROUTE)} icon="fas fa-clock-rotate-left">
        {app.translator.trans('nwnuyhs-history.forum.nav')}
      </LinkButton>,
      88
    );
  });

  // on the history page, a discussion's menu can take it out of the history
  extendMethod(DiscussionControls, 'userControls', (items: ItemList<Mithril.Children>, discussion: Discussion) => {
    if (!app.session.user || !app.current.matches(HistoryPage)) return;

    items.add(
      'removeFromHistory',
      <Button icon="fas fa-xmark" onclick={() => removeFromHistory(discussion)}>
        {app.translator.trans('nwnuyhs-history.forum.remove')}
      </Button>,
      -100
    );
  });
});
