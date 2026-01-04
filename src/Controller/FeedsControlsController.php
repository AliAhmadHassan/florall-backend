<?php
namespace App\Controller;

use App\Controller\AppController;

/**
 * FeedsControls Controller
 *
 * @property \App\Model\Table\FeedsControlsTable $FeedsControls
 */
class FeedsControlsController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Feeds']
        ];
        $feedsControls = $this->paginate($this->FeedsControls);

        $this->set(compact('feedsControls'));
        $this->set('_serialize', ['feedsControls']);
    }

    /**
     * View method
     *
     * @param string|null $id Feeds Control id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $feedsControl = $this->FeedsControls->get($id, [
            'contain' => ['Feeds']
        ]);

        $this->set('feedsControl', $feedsControl);
        $this->set('_serialize', ['feedsControl']);
    }
    
    public function getTable($id = null, $qtdRegs = null)
    {
    	if($id == -1)
    	
    	$feedsControls = $this->FeedsControls->find('all', array(
    			'conditions' => array(
    					'feed_id >= ' => $id,
    					'feed_id <= ' => $id + $qtdRegs
    			)
    	));
    	
    	//$this->set('feedsControl', $feedsControls);
    	//$this->set('_serialize', ['feedsControl']);
    	
    	return $feedsControls;
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $feedsControl = $this->FeedsControls->newEntity();
        if ($this->request->is('post')) {
            $feedsControl = $this->FeedsControls->patchEntity($feedsControl, $this->request->getData());
            if ($this->FeedsControls->save($feedsControl)) {
                $this->Flash->success(__('The feeds control has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds control could not be saved. Please, try again.'));
        }
        $feeds = $this->FeedsControls->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsControl', 'feeds'));
        $this->set('_serialize', ['feedsControl']);
    }

    /**
     * Edit method
     *
     * @param string|null $id Feeds Control id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $feedsControl = $this->FeedsControls->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $feedsControl = $this->FeedsControls->patchEntity($feedsControl, $this->request->getData());
            if ($this->FeedsControls->save($feedsControl)) {
                $this->Flash->success(__('The feeds control has been saved.'));

                return $this->redirect(['action' => 'index']);
            }
            $this->Flash->error(__('The feeds control could not be saved. Please, try again.'));
        }
        $feeds = $this->FeedsControls->Feeds->find('list', ['limit' => 200]);
        $this->set(compact('feedsControl', 'feeds'));
        $this->set('_serialize', ['feedsControl']);
    }

    /**
     * Delete method
     *
     * @param string|null $id Feeds Control id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $feedsControl = $this->FeedsControls->get($id);
        if ($this->FeedsControls->delete($feedsControl)) {
            $this->Flash->success(__('The feeds control has been deleted.'));
        } else {
            $this->Flash->error(__('The feeds control could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
