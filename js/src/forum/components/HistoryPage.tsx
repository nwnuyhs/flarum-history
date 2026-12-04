import app from 'flarum/forum/app';
import Page, { type IPageAttrs } from 'flarum/common/components/Page';
import Button from 'flarum/common/components/Button';
import Icon from 'flarum/common/components/Icon';
import extractText from 'flarum/common/utils/extractText';
import DiscussionList from 'flarum/forum/components/DiscussionList';
import IndexSidebar from 'flarum/forum/components/IndexSidebar';
import PageStructure from 'flarum/forum/components/PageStructure';
import DiscussionListState from 'flarum/forum/states/DiscussionListState';
import type Discussion from 'flarum/common/models/Discussion';
import type Mithril from 'mithril';

export const ROUTE = 'nwnuyhs-history';
export const PAUSED = 'historyPaused';

const t = (key: string, params?: Record<string, any>) => app.translator.trans(`nwnuyhs-history.forum.${key}`, params);

/** the list on screen, so a discussion taken out of the history leaves it at once */
let current: DiscussionListState | null = null;

export function isPaused(): boolean {
  return !!app.session.user?.preferences()?.[PAUSED];
}

/** Take one discussion out of the actor's history. */
export function removeFromHistory(discussion: Discussion): Promise<void> {
  const id = discussion.id();

  return app
    .request({ method: 'DELETE', url: `${app.forum.attribute('apiUrl')}/history/${id}` })
    .then(() => {
      current?.deleteDiscussion(discussion);
      m.redraw();
    });
}

/**
 * /history: the discussions the member opened, most recent first.
 *
 * The list is core's DiscussionList with the `viewed` filter, so it looks and
 * paginates like the home page; the server orders it by when each discussion
 * was last opened, whatever sort is asked.
 */
export default class HistoryPage extends Page {
  state!: DiscussionListState;
  busy = false;

  oninit(vnode: Mithril.Vnode<IPageAttrs, this>) {
    super.oninit(vnode);

    // guests have no history
    if (!app.session.user) {
      m.route.set(app.route('index'));
      return;
    }

    // `filter` must be nested: DiscussionListState only spreads params.filter into the request
    this.state = new DiscussionListState({ filter: { viewed: true }, sort: 'latest' });
    current = this.state;
    this.state.refresh();

    const title = extractText(t('title'));
    app.history.push(ROUTE, title);
    app.setTitle(title);
    app.setTitleCount(0);
  }

  onremove(vnode: Mithril.VnodeDOM<IPageAttrs, this>) {
    super.onremove(vnode);
    if (current === this.state) current = null;
  }

  view() {
    if (!this.state) return null;

    return (
      <PageStructure className="HistoryPage IndexPage" hero={() => this.hero()} sidebar={() => <IndexSidebar />}>
        <div className="HistoryPage-toolbar IndexPage-toolbar">
          <ul className="IndexPage-toolbar-action HistoryPage-actions">
            <li>
              <Button className="Button" icon={isPaused() ? 'fas fa-play' : 'fas fa-pause'} onclick={() => this.togglePause()} disabled={this.busy}>
                {t(isPaused() ? 'resume' : 'pause')}
              </Button>
            </li>
            <li>
              <Button className="Button" icon="far fa-trash-can" onclick={() => this.clear()} disabled={this.busy || !this.state.hasItems()}>
                {t('clear')}
              </Button>
            </li>
          </ul>
        </div>
        {isPaused() ? (
          <div className="HistoryPage-paused">
            <Icon name="fas fa-circle-pause" /> {t('paused')}
          </div>
        ) : null}
        {!this.state.isInitialLoading() && !this.state.hasItems() ? (
          <div className="HistoryPage-empty">
            <Icon name="fas fa-clock-rotate-left" />
            <p>{t('empty')}</p>
          </div>
        ) : (
          <DiscussionList state={this.state} />
        )}
      </PageStructure>
    );
  }

  hero() {
    return (
      <header className="Hero HistoryPageHero">
        <div className="container">
          <div className="containerNarrow">
            <h1 className="Hero-title">
              <Icon name="fas fa-clock-rotate-left" /> {t('title')}
            </h1>
            <div className="Hero-subtitle">{t('subtitle')}</div>
          </div>
        </div>
      </header>
    );
  }

  togglePause() {
    const user = app.session.user;
    if (!user) return;

    this.busy = true;
    user.savePreferences({ [PAUSED]: !isPaused() }).finally(() => {
      this.busy = false;
      m.redraw();
    });
  }

  clear() {
    if (!confirm(extractText(t('clear_confirm')))) return;

    this.busy = true;
    app
      .request({ method: 'DELETE', url: `${app.forum.attribute('apiUrl')}/history` })
      .then(() => {
        this.state.clear();
        app.alerts.show({ type: 'success' }, t('cleared'));
      })
      .finally(() => {
        this.busy = false;
        m.redraw();
      });
  }
}
