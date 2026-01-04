<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * FeedsThreeDays Controller
 *
 * @property \App\Model\Table\FeedsThreeDaysTable $FeedsThreeDays
 */
class FeedsThreeDaysController extends AppController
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
        $feedsThreeDays = $this->paginate($this->FeedsThreeDays);

        $this->set(compact('feedsThreeDays'));
        $this->set('_serialize', ['feedsThreeDays']);
    }

    /**
     * View method
     *
     * @param string|null $id Feeds Three Day id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $feedsThreeDay = $this->FeedsThreeDays->get($id, [
            'contain' => ['Pages', 'Feeds']
        ]);

        $this->set('feedsThreeDay', $feedsThreeDay);
        $this->set('_serialize', ['feedsThreeDay']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $feedsThreeDay = $this->FeedsThreeDays->newEntity();
        if ($this->request->is('post')) {
            $feedsThreeDay = $this->FeedsThreeDays->patchEntity($feedsThreeDay, $this->request->getData());
            if ($this->FeedsThreeDays->save($feedsThreeDay)) {
                $this->Flash->success(__('The feeds three day has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds three day could not be saved. Please, try again.'));
        }
        $pages = $this->FeedsThreeDays->Pages->find('list', ['limit' => 200]);
        $feeds = $this->FeedsThreeDays->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsThreeDay', 'pages', 'feeds'));
        $this->set('_serialize', ['feedsThreeDay']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Feeds Three Day id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $feedsThreeDay = $this->FeedsThreeDays->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $feedsThreeDay = $this->FeedsThreeDays->patchEntity($feedsThreeDay, $this->request->getData());
            if ($this->FeedsThreeDays->save($feedsThreeDay)) {
                $this->Flash->success(__('The feeds three day has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds three day could not be saved. Please, try again.'));
        }
        $pages = $this->FeedsThreeDays->Pages->find('list', ['limit' => 200]);
        $feeds = $this->FeedsThreeDays->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsThreeDay', 'pages', 'feeds'));
        $this->set('_serialize', ['feedsThreeDay']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Feeds Three Day id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $feedsThreeDay = $this->FeedsThreeDays->get($id);
        if ($this->FeedsThreeDays->delete($feedsThreeDay)) {
            $this->Flash->success(__('The feeds three day has been deleted.'));
        } else {
            $this->Flash->error(__('The feeds three day could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
