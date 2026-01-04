<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * Publicities Controller
 *
 * @property \App\Model\Table\PublicitiesTable $Publicities
 */
class PublicitiesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Pages']
        ];
        $publicities = $this->paginate($this->Publicities);

        $this->set(compact('publicities'));
        $this->set('_serialize', ['publicities']);
    }

    /**
     * View method
     *
     * @param string|null $id Publicity id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $publicity = $this->Publicities->get($id, [
            'contain' => ['Pages', 'Feeds', 'Shares', 'Stories', 'PublicitiesAdverts']
        ]);

        $this->set('publicity', $publicity);
        $this->set('_serialize', ['publicity']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $publicity = $this->Publicities->newEntity();
        if ($this->request->is('post')) {
            $publicity = $this->Publicities->patchEntity($publicity, $this->request->getData());
            if ($this->Publicities->save($publicity)) {
                $this->Flash->success(__('The publicity has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicity could not be saved. Please, try again.'));
        }
        $pages = $this->Publicities->Pages->find('list', ['limit' => 200]);
        $feeds = $this->Publicities->Feeds->find('list', ['limit' => 200]);
        $shares = $this->Publicities->Shares->find('list', ['limit' => 200]);
        $stories = $this->Publicities->Stories->find('list', ['limit' => 200]);
        $this->set(compact('publicity', 'pages', 'feeds', 'shares', 'stories'));
        $this->set('_serialize', ['publicity']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Publicity id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $publicity = $this->Publicities->get($id, [
            'contain' => ['Feeds', 'Shares', 'Stories']
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $publicity = $this->Publicities->patchEntity($publicity, $this->request->getData());
            if ($this->Publicities->save($publicity)) {
                $this->Flash->success(__('The publicity has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicity could not be saved. Please, try again.'));
        }
        $pages = $this->Publicities->Pages->find('list', ['limit' => 200]);
        $feeds = $this->Publicities->Feeds->find('list', ['limit' => 200]);
        $shares = $this->Publicities->Shares->find('list', ['limit' => 200]);
        $stories = $this->Publicities->Stories->find('list', ['limit' => 200]);
        $this->set(compact('publicity', 'pages', 'feeds', 'shares', 'stories'));
        $this->set('_serialize', ['publicity']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Publicity id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $publicity = $this->Publicities->get($id);
        if ($this->Publicities->delete($publicity)) {
            $this->Flash->success(__('The publicity has been deleted.'));
        } else {
            $this->Flash->error(__('The publicity could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
