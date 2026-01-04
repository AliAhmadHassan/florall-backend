<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * PublicitiesFeeds Controller
 *
 * @property \App\Model\Table\PublicitiesFeedsTable $PublicitiesFeeds
 */
class PublicitiesFeedsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Publicities', 'Feeds']
        ];
        $publicitiesFeeds = $this->paginate($this->PublicitiesFeeds);

        $this->set(compact('publicitiesFeeds'));
        $this->set('_serialize', ['publicitiesFeeds']);
    }

    /**
     * View method
     *
     * @param string|null $id Publicities Feed id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $publicitiesFeed = $this->PublicitiesFeeds->get($id, [
            'contain' => ['Publicities', 'Feeds']
        ]);

        $this->set('publicitiesFeed', $publicitiesFeed);
        $this->set('_serialize', ['publicitiesFeed']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $publicitiesFeed = $this->PublicitiesFeeds->newEntity();
        if ($this->request->is('post')) {
            $publicitiesFeed = $this->PublicitiesFeeds->patchEntity($publicitiesFeed, $this->request->getData());
            if ($this->PublicitiesFeeds->save($publicitiesFeed)) {
                $this->Flash->success(__('The publicities feed has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities feed could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesFeeds->Publicities->find('list', ['limit' => 200]);
        $feeds = $this->PublicitiesFeeds->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesFeed', 'publicities', 'feeds'));
        $this->set('_serialize', ['publicitiesFeed']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Publicities Feed id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $publicitiesFeed = $this->PublicitiesFeeds->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $publicitiesFeed = $this->PublicitiesFeeds->patchEntity($publicitiesFeed, $this->request->getData());
            if ($this->PublicitiesFeeds->save($publicitiesFeed)) {
                $this->Flash->success(__('The publicities feed has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities feed could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesFeeds->Publicities->find('list', ['limit' => 200]);
        $feeds = $this->PublicitiesFeeds->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesFeed', 'publicities', 'feeds'));
        $this->set('_serialize', ['publicitiesFeed']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Publicities Feed id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $publicitiesFeed = $this->PublicitiesFeeds->get($id);
        if ($this->PublicitiesFeeds->delete($publicitiesFeed)) {
            $this->Flash->success(__('The publicities feed has been deleted.'));
        } else {
            $this->Flash->error(__('The publicities feed could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
