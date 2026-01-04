<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * InformationTypes Controller
 *
 * @property \App\Model\Table\InformationTypesTable $InformationTypes
 */
class InformationTypesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $informationTypes = $this->paginate($this->InformationTypes);

        $this->set(compact('informationTypes'));
        $this->set('_serialize', ['informationTypes']);
    }

    /**
     * View method
     *
     * @param string|null $id Information Type id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $informationType = $this->InformationTypes->get($id, [
            'contain' => []
        ]);

        $this->set('informationType', $informationType);
        $this->set('_serialize', ['informationType']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $informationType = $this->InformationTypes->newEntity();
        if ($this->request->is('post')) {
            $informationType = $this->InformationTypes->patchEntity($informationType, $this->request->getData());
            if ($this->InformationTypes->save($informationType)) {
                $this->Flash->success(__('The information type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The information type could not be saved. Please, try again.'));
        }
        $this->set(compact('informationType'));
        $this->set('_serialize', ['informationType']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Information Type id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $informationType = $this->InformationTypes->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $informationType = $this->InformationTypes->patchEntity($informationType, $this->request->getData());
            if ($this->InformationTypes->save($informationType)) {
                $this->Flash->success(__('The information type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The information type could not be saved. Please, try again.'));
        }
        $this->set(compact('informationType'));
        $this->set('_serialize', ['informationType']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Information Type id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $informationType = $this->InformationTypes->get($id);
        if ($this->InformationTypes->delete($informationType)) {
            $this->Flash->success(__('The information type has been deleted.'));
        } else {
            $this->Flash->error(__('The information type could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
