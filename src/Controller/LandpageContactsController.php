<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * LandpageContacts Controller
 *
 * @property \App\Model\Table\LandpageContactsTable $LandpageContacts
 */
class LandpageContactsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $landpageContacts = $this->paginate($this->LandpageContacts);

        $this->set(compact('landpageContacts'));
        $this->set('_serialize', ['landpageContacts']);
    }

    /**
     * View method
     *
     * @param string|null $id Landpage Contact id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $landpageContact = $this->LandpageContacts->get($id, [
            'contain' => []
        ]);

        $this->set('landpageContact', $landpageContact);
        $this->set('_serialize', ['landpageContact']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $landpageContact = $this->LandpageContacts->newEntity();
        if ($this->request->is('post')) {
            $landpageContact = $this->LandpageContacts->patchEntity($landpageContact, $this->request->getData());
            if ($this->LandpageContacts->save($landpageContact)) {
                $this->Flash->success(__('The landpage contact has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The landpage contact could not be saved. Please, try again.'));
        }
        $this->set(compact('landpageContact'));
        $this->set('_serialize', ['landpageContact']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Landpage Contact id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $landpageContact = $this->LandpageContacts->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $landpageContact = $this->LandpageContacts->patchEntity($landpageContact, $this->request->getData());
            if ($this->LandpageContacts->save($landpageContact)) {
                $this->Flash->success(__('The landpage contact has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The landpage contact could not be saved. Please, try again.'));
        }
        $this->set(compact('landpageContact'));
        $this->set('_serialize', ['landpageContact']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Landpage Contact id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $landpageContact = $this->LandpageContacts->get($id);
        if ($this->LandpageContacts->delete($landpageContact)) {
            $this->Flash->success(__('The landpage contact has been deleted.'));
        } else {
            $this->Flash->error(__('The landpage contact could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
