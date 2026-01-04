<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * PublicitiesAdverts Controller
 *
 * @property \App\Model\Table\PublicitiesAdvertsTable $PublicitiesAdverts
 */
class PublicitiesAdvertsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Publicities', 'Adverts']
        ];
        $publicitiesAdverts = $this->paginate($this->PublicitiesAdverts);

        $this->set(compact('publicitiesAdverts'));
        $this->set('_serialize', ['publicitiesAdverts']);
    }

    /**
     * View method
     *
     * @param string|null $id Publicities Advert id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $publicitiesAdvert = $this->PublicitiesAdverts->get($id, [
            'contain' => ['Publicities', 'Adverts']
        ]);

        $this->set('publicitiesAdvert', $publicitiesAdvert);
        $this->set('_serialize', ['publicitiesAdvert']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $publicitiesAdvert = $this->PublicitiesAdverts->newEntity();
        if ($this->request->is('post')) {
            $publicitiesAdvert = $this->PublicitiesAdverts->patchEntity($publicitiesAdvert, $this->request->getData());
            if ($this->PublicitiesAdverts->save($publicitiesAdvert)) {
                $this->Flash->success(__('The publicities advert has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities advert could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesAdverts->Publicities->find('list', ['limit' => 200]);
        $adverts = $this->PublicitiesAdverts->Adverts->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesAdvert', 'publicities', 'adverts'));
        $this->set('_serialize', ['publicitiesAdvert']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Publicities Advert id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $publicitiesAdvert = $this->PublicitiesAdverts->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $publicitiesAdvert = $this->PublicitiesAdverts->patchEntity($publicitiesAdvert, $this->request->getData());
            if ($this->PublicitiesAdverts->save($publicitiesAdvert)) {
                $this->Flash->success(__('The publicities advert has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The publicities advert could not be saved. Please, try again.'));
        }
        $publicities = $this->PublicitiesAdverts->Publicities->find('list', ['limit' => 200]);
        $adverts = $this->PublicitiesAdverts->Adverts->find('list', ['limit' => 200]);
        $this->set(compact('publicitiesAdvert', 'publicities', 'adverts'));
        $this->set('_serialize', ['publicitiesAdvert']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Publicities Advert id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $publicitiesAdvert = $this->PublicitiesAdverts->get($id);
        if ($this->PublicitiesAdverts->delete($publicitiesAdvert)) {
            $this->Flash->success(__('The publicities advert has been deleted.'));
        } else {
            $this->Flash->error(__('The publicities advert could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
