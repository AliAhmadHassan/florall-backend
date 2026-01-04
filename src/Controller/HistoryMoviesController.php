<?php
namespace App\Controller;

use App\Controller\AppController;
use App\Controller\Component\movies;

/**
 * HistoryMovies Controller
 *
 * @property \App\Model\Table\HistoryMoviesTable $HistoryMovies
 */
class HistoryMoviesController extends AppController
{

    /**
     * Index method
     *
     * @return \Cake\Network\Response|null
     */
    public function index()
    {
        $this->paginate = [
            'contain' => ['Stories']
        ];
        $historyMovies = $this->paginate($this->HistoryMovies);

        $this->set(compact('historyMovies'));
        $this->set('_serialize', ['historyMovies']);
    }

    /**
     * View method
     *
     * @param string|null $id History Movie id.
     * @return \Cake\Network\Response|null
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function view($id = null)
    {
        $historyMovie = $this->HistoryMovies->get($id, [
            'contain' => ['Stories']
        ]);

        $this->set('historyMovie', $historyMovie);
        $this->set('_serialize', ['historyMovie']);
    }
    
    public function getByHistoryId($id = null)
    {
    	$historyMovies = $this->HistoryMovies->find('all', array(
    			'conditions' => array(
    					'history_id' => $id
    			),
    			'order' => 'id'
    	));
    	
    	$this->set(compact('historyMovies'));
    	$this->set('_serialize', ['historyMovies']);
    }

    /**
     * Add method
     *
     * @return \Cake\Network\Response|null Redirects on successful add, renders view otherwise.
     */
    public function add()
    {
        $historyMovie = $this->HistoryMovies->newEntity();
        if ($this->request->is('post')) {
            $historyMovie = $this->HistoryMovies->patchEntity($historyMovie, $this->request->getData());
            
            if($historyMovie->movie_patch != "")
            	$historyMovie->movie_patch= (new movies())->save($historyMovie->movie_patch);
            
            if ($this->HistoryMovies->save($historyMovie)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $historyMovie->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The history movie has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The history movie could not be saved. Please, try again.'));
            }
        }
        $stories = $this->HistoryMovies->Stories->find('list', ['limit' => 200]);
        $this->set(compact('historyMovie', 'stories'));
        $this->set('_serialize', ['historyMovie']);
    }

    /**
     * Edit method
     *
     * @param string|null $id History Movie id.
     * @return \Cake\Network\Response|null Redirects on successful edit, renders view otherwise.
     * @throws \Cake\Network\Exception\NotFoundException When record not found.
     */
    public function edit($id = null)
    {
        $historyMovie = $this->HistoryMovies->get($id, [
            'contain' => []
        ]);
        if ($this->request->is(['patch', 'post', 'put'])) {
            $historyMovie = $this->HistoryMovies->patchEntity($historyMovie, $this->request->getData());
            if ($this->HistoryMovies->save($historyMovie)) {
            	if($this->returnAPI){
            		$this->sucesso= true;
            		$this->idPK = $historyMovie->id;
            		return;
            	}
            	else{
                	$this->Flash->success(__('The history movie has been saved.'));
                	return $this->redirect(['action' => 'index']);
            	}
            }
            if($this->returnAPI){
            	$this->sucesso= false;
            	return;
            }
            else{
            	$this->Flash->error(__('The history movie could not be saved. Please, try again.'));
            }
        }
        $stories = $this->HistoryMovies->Stories->find('list', ['limit' => 200]);
        $this->set(compact('historyMovie', 'stories'));
        $this->set('_serialize', ['historyMovie']);
    }
    
    public function save()
    {
    	$HttpJsonResult = array();
    	if ($this->request->is(['patch', 'post', 'put'])) {
    		$id = $this->request->getData()['id'];
    		
    		if($id> 0){
    			$this->edit($id);
    		}
    		else{
    			$this->add();
    		}
    		
    		if($this->sucesso == true){
    			$HttpJsonResult['status'] = 1;
    			$HttpJsonResult['msg'] = 'The history movie has been saved.';
    			$HttpJsonResult['pk'] = $this->idPK;
    		}
    		else{
    			$HttpJsonResult['status'] = 0;
    			$HttpJsonResult['msg'] = 'The history movie could not be saved. Please, try again.';
    			$HttpJsonResult['pk'] = 0;
    		}
    	}
    	$this->set(compact('HttpJsonResult'));
    	$this->set('_serialize', ['HttpJsonResult']);
    }

    /**
     * Delete method
     *
     * @param string|null $id History Movie id.
     * @return \Cake\Network\Response|null Redirects to index.
     * @throws \Cake\Datasource\Exception\RecordNotFoundException When record not found.
     */
    public function delete($id = null)
    {
        $this->request->allowMethod(['post', 'delete']);
        $historyMovie = $this->HistoryMovies->get($id);
        if ($this->HistoryMovies->delete($historyMovie)) {
            $this->Flash->success(__('The history movie has been deleted.'));
        } else {
            $this->Flash->error(__('The history movie could not be deleted. Please, try again.'));
        }

        return $this->redirect(['action' => 'index']);
    }
}
