<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * FeedsFourDays Controller
 *
 * @property \App\Model\Table\FeedsFourDaysTable $FeedsFourDays
 */
class FeedsFourDaysController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages', 'Feeds']
        ];
        $feedsFourDays = $this->paginate($this->FeedsFourDays);

        $this->set(compact('feedsFourDays'));
        $this->set('_serialize', ['feedsFourDays']);
    }

    /**
     * View method
     *
     * @param string|null $id Feeds Four Day id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $feedsFourDay = $this->FeedsFourDays->get($id, [
            'contain' => ['Pages', 'Feeds']
        ]);

        $this->set('feedsFourDay', $feedsFourDay);
        $this->set('_serialize', ['feedsFourDay']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $feedsFourDay = $this->FeedsFourDays->newEntity();
        if ($this->request->is('post')) {
            $feedsFourDay = $this->FeedsFourDays->patchEntity($feedsFourDay, $this->request->getData());
            if ($this->FeedsFourDays->save($feedsFourDay)) {
                $this->Flash->success(__('The feeds four day has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds four day could not be saved. Please, try again.'));
        }
        $pages = $this->FeedsFourDays->Pages->find('list', ['limit' => 200]);
        $feeds = $this->FeedsFourDays->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsFourDay', 'pages', 'feeds'));
        $this->set('_serialize', ['feedsFourDay']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Feeds Four Day id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $feedsFourDay = $this->FeedsFourDays->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $feedsFourDay = $this->FeedsFourDays->patchEntity($feedsFourDay, $this->request->getData());
            if ($this->FeedsFourDays->save($feedsFourDay)) {
                $this->Flash->success(__('The feeds four day has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds four day could not be saved. Please, try again.'));
        }
        $pages = $this->FeedsFourDays->Pages->find('list', ['limit' => 200]);
        $feeds = $this->FeedsFourDays->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsFourDay', 'pages', 'feeds'));
        $this->set('_serialize', ['feedsFourDay']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Feeds Four Day id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $feedsFourDay = $this->FeedsFourDays->get($id);
        if ($this->FeedsFourDays->delete($feedsFourDay)) {
            $this->Flash->success(__('The feeds four day has been deleted.'));
        } else {
            $this->Flash->error(__('The feeds four day could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
