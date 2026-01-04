<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * UsersOrigem Controller
 *
 * @property \App\Model\Table\UsersOrigemTable $UsersOrigem
 */
class UsersOrigemController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $usersOrigem = $this->paginate($this->UsersOrigem);

        $this->set(compact('usersOrigem'));
        $this->set('_serialize', ['usersOrigem']);
    }

    /**
     * View method
     *
     * @param string|null $id Users Origem id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $usersOrigem = $this->UsersOrigem->get($id, [
            'contain' => []
        ]);

        $this->set('usersOrigem', $usersOrigem);
        $this->set('_serialize', ['usersOrigem']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $usersOrigem = $this->UsersOrigem->newEntity();
        if ($this->request->is('post')) {
            $usersOrigem = $this->UsersOrigem->patchEntity($usersOrigem, $this->request->getData());
            if ($this->UsersOrigem->save($usersOrigem)) {
                $this->Flash->success(__('The users origem has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users origem could not be saved. Please, try again.'));
        }
        $this->set(compact('usersOrigem'));
        $this->set('_serialize', ['usersOrigem']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Users Origem id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $usersOrigem = $this->UsersOrigem->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $usersOrigem = $this->UsersOrigem->patchEntity($usersOrigem, $this->request->getData());
            if ($this->UsersOrigem->save($usersOrigem)) {
                $this->Flash->success(__('The users origem has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The users origem could not be saved. Please, try again.'));
        }
        $this->set(compact('usersOrigem'));
        $this->set('_serialize', ['usersOrigem']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Users Origem id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $usersOrigem = $this->UsersOrigem->get($id);
        if ($this->UsersOrigem->delete($usersOrigem)) {
            $this->Flash->success(__('The users origem has been deleted.'));
        } else {
            $this->Flash->error(__('The users origem could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
