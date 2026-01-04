<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * PublicitiesShares Controller
 *
 * @property \App\Model\Table\PublicitiesSharesTable $PublicitiesShares
 */
class PublicitiesSharesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Publicities', 'Shares']
        ];
        $publicitiesShares = $this->paginate($this->PublicitiesShares);

        $this->set(compact('publicitiesShares'));
        $this->set('_serialize', ['publicitiesShares']);
    }

    /**
     * View method
     *
     * @param string|null $id Publicities Share id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $publicitiesShare = $this->PublicitiesShares->get($id, [
            'contain' => ['Publicities', 'Shares']
        ]);

        $this->set('publicitiesShare', $publicitiesShare);
        $this->set('_serialize', ['publicitiesShare']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $publicitiesShare = $this->PublicitiesShares->newEntity();
        if ($this->request->is('post')) {
            $publicitiesShare = $this->PublicitiesShares->patchEntity($publicitiesShare, $this->request->getData());
            if ($this->PublicitiesShares->save($publicitiesShare)) {
                $this->Flash->success(__('The publicities share has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities share could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesShares->Publicities->find('list', ['limit' => 200]);
        $shares = $this->PublicitiesShares->Shares->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesShare', 'publicities', 'shares'));
        $this->set('_serialize', ['publicitiesShare']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Publicities Share id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $publicitiesShare = $this->PublicitiesShares->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $publicitiesShare = $this->PublicitiesShares->patchEntity($publicitiesShare, $this->request->getData());
            if ($this->PublicitiesShares->save($publicitiesShare)) {
                $this->Flash->success(__('The publicities share has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities share could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesShares->Publicities->find('list', ['limit' => 200]);
        $shares = $this->PublicitiesShares->Shares->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesShare', 'publicities', 'shares'));
        $this->set('_serialize', ['publicitiesShare']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Publicities Share id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $publicitiesShare = $this->PublicitiesShares->get($id);
        if ($this->PublicitiesShares->delete($publicitiesShare)) {
            $this->Flash->success(__('The publicities share has been deleted.'));
        } else {
            $this->Flash->error(__('The publicities share could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
