<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * ActivitiesTypes Controller
 *
 * @property \App\Model\Table\ActivitiesTypesTable $ActivitiesTypes
 */
class ActivitiesTypesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $activitiesTypes = $this->paginate($this->ActivitiesTypes);

        $this->set(compact('activitiesTypes'));
        $this->set('_serialize', ['activitiesTypes']);
    }

    /**
     * View method
     *
     * @param string|null $id Activities Type id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $activitiesType = $this->ActivitiesTypes->get($id, [
            'contain' => []
        ]);

        $this->set('activitiesType', $activitiesType);
        $this->set('_serialize', ['activitiesType']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $activitiesType = $this->ActivitiesTypes->newEntity();
        if ($this->request->is('post')) {
            $activitiesType = $this->ActivitiesTypes->patchEntity($activitiesType, $this->request->getData());
            if ($this->ActivitiesTypes->save($activitiesType)) {
                $this->Flash->success(__('The activities type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The activities type could not be saved. Please, try again.'));
        }
        $this->set(compact('activitiesType'));
        $this->set('_serialize', ['activitiesType']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Activities Type id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $activitiesType = $this->ActivitiesTypes->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $activitiesType = $this->ActivitiesTypes->patchEntity($activitiesType, $this->request->getData());
            if ($this->ActivitiesTypes->save($activitiesType)) {
                $this->Flash->success(__('The activities type has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The activities type could not be saved. Please, try again.'));
        }
        $this->set(compact('activitiesType'));
        $this->set('_serialize', ['activitiesType']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Activities Type id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $activitiesType = $this->ActivitiesTypes->get($id);
        if ($this->ActivitiesTypes->delete($activitiesType)) {
            $this->Flash->success(__('The activities type has been deleted.'));
        } else {
            $this->Flash->error(__('The activities type could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
