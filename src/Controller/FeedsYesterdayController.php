<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * FeedsYesterday Controller
 *
 * @property \App\Model\Table\FeedsYesterdayTable $FeedsYesterday
 */
class FeedsYesterdayController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Feeds', 'Pages']
        ];
        $feedsYesterday = $this->paginate($this->FeedsYesterday);

        $this->set(compact('feedsYesterday'));
        $this->set('_serialize', ['feedsYesterday']);
    }

    /**
     * View method
     *
     * @param string|null $id Feeds Yesterday id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $feedsYesterday = $this->FeedsYesterday->get($id, [
            'contain' => ['Feeds', 'Pages']
        ]);

        $this->set('feedsYesterday', $feedsYesterday);
        $this->set('_serialize', ['feedsYesterday']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $feedsYesterday = $this->FeedsYesterday->newEntity();
        if ($this->request->is('post')) {
            $feedsYesterday = $this->FeedsYesterday->patchEntity($feedsYesterday, $this->request->getData());
            if ($this->FeedsYesterday->save($feedsYesterday)) {
                $this->Flash->success(__('The feeds yesterday has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds yesterday could not be saved. Please, try again.'));
        }
        $feeds = $this->FeedsYesterday->Feeds->find('list', ['limit' => 200]);
        $pages = $this->FeedsYesterday->Pages->find('list', ['limit' => 200]);
        $this->set(compact('feedsYesterday', 'feeds', 'pages'));
        $this->set('_serialize', ['feedsYesterday']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Feeds Yesterday id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $feedsYesterday = $this->FeedsYesterday->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $feedsYesterday = $this->FeedsYesterday->patchEntity($feedsYesterday, $this->request->getData());
            if ($this->FeedsYesterday->save($feedsYesterday)) {
                $this->Flash->success(__('The feeds yesterday has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds yesterday could not be saved. Please, try again.'));
        }
        $feeds = $this->FeedsYesterday->Feeds->find('list', ['limit' => 200]);
        $pages = $this->FeedsYesterday->Pages->find('list', ['limit' => 200]);
        $this->set(compact('feedsYesterday', 'feeds', 'pages'));
        $this->set('_serialize', ['feedsYesterday']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Feeds Yesterday id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $feedsYesterday = $this->FeedsYesterday->get($id);
        if ($this->FeedsYesterday->delete($feedsYesterday)) {
            $this->Flash->success(__('The feeds yesterday has been deleted.'));
        } else {
            $this->Flash->error(__('The feeds yesterday could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
