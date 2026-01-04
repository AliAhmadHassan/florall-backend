<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * PublicitiesStories Controller
 *
 * @property \App\Model\Table\PublicitiesStoriesTable $PublicitiesStories
 */
class PublicitiesStoriesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Publicities', 'Stories']
        ];
        $publicitiesStories = $this->paginate($this->PublicitiesStories);

        $this->set(compact('publicitiesStories'));
        $this->set('_serialize', ['publicitiesStories']);
    }

    /**
     * View method
     *
     * @param string|null $id Publicities Story id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $publicitiesStory = $this->PublicitiesStories->get($id, [
            'contain' => ['Publicities', 'Stories']
        ]);

        $this->set('publicitiesStory', $publicitiesStory);
        $this->set('_serialize', ['publicitiesStory']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $publicitiesStory = $this->PublicitiesStories->newEntity();
        if ($this->request->is('post')) {
            $publicitiesStory = $this->PublicitiesStories->patchEntity($publicitiesStory, $this->request->getData());
            if ($this->PublicitiesStories->save($publicitiesStory)) {
                $this->Flash->success(__('The publicities story has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities story could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesStories->Publicities->find('list', ['limit' => 200]);
        $stories = $this->PublicitiesStories->Stories->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesStory', 'publicities', 'stories'));
        $this->set('_serialize', ['publicitiesStory']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Publicities Story id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $publicitiesStory = $this->PublicitiesStories->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $publicitiesStory = $this->PublicitiesStories->patchEntity($publicitiesStory, $this->request->getData());
            if ($this->PublicitiesStories->save($publicitiesStory)) {
                $this->Flash->success(__('The publicities story has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities story could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesStories->Publicities->find('list', ['limit' => 200]);
        $stories = $this->PublicitiesStories->Stories->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesStory', 'publicities', 'stories'));
        $this->set('_serialize', ['publicitiesStory']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Publicities Story id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $publicitiesStory = $this->PublicitiesStories->get($id);
        if ($this->PublicitiesStories->delete($publicitiesStory)) {
            $this->Flash->success(__('The publicities story has been deleted.'));
        } else {
            $this->Flash->error(__('The publicities story could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
