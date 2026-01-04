<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * FeedsTwoDays Controller
 *
 * @property \App\Model\Table\FeedsTwoDaysTable $FeedsTwoDays
 */
class FeedsTwoDaysController extends AppController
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
        $feedsTwoDays = $this->paginate($this->FeedsTwoDays);

        $this->set(compact('feedsTwoDays'));
        $this->set('_serialize', ['feedsTwoDays']);
    }

    /**
     * View method
     *
     * @param string|null $id Feeds Two Day id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $feedsTwoDay = $this->FeedsTwoDays->get($id, [
            'contain' => ['Pages', 'Feeds']
        ]);

        $this->set('feedsTwoDay', $feedsTwoDay);
        $this->set('_serialize', ['feedsTwoDay']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $feedsTwoDay = $this->FeedsTwoDays->newEntity();
        if ($this->request->is('post')) {
            $feedsTwoDay = $this->FeedsTwoDays->patchEntity($feedsTwoDay, $this->request->getData());
            if ($this->FeedsTwoDays->save($feedsTwoDay)) {
                $this->Flash->success(__('The feeds two day has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds two day could not be saved. Please, try again.'));
        }
        $pages = $this->FeedsTwoDays->Pages->find('list', ['limit' => 200]);
        $feeds = $this->FeedsTwoDays->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsTwoDay', 'pages', 'feeds'));
        $this->set('_serialize', ['feedsTwoDay']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Feeds Two Day id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $feedsTwoDay = $this->FeedsTwoDays->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $feedsTwoDay = $this->FeedsTwoDays->patchEntity($feedsTwoDay, $this->request->getData());
            if ($this->FeedsTwoDays->save($feedsTwoDay)) {
                $this->Flash->success(__('The feeds two day has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds two day could not be saved. Please, try again.'));
        }
        $pages = $this->FeedsTwoDays->Pages->find('list', ['limit' => 200]);
        $feeds = $this->FeedsTwoDays->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsTwoDay', 'pages', 'feeds'));
        $this->set('_serialize', ['feedsTwoDay']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Feeds Two Day id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $feedsTwoDay = $this->FeedsTwoDays->get($id);
        if ($this->FeedsTwoDays->delete($feedsTwoDay)) {
            $this->Flash->success(__('The feeds two day has been deleted.'));
        } else {
            $this->Flash->error(__('The feeds two day could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
