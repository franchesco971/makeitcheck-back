import axios from 'axios';
import { API_URL } from '../config';
import Contract from '../models/Contract.';
import AbstractService from './AbstractService';
import utils from './utils';

class ContractService extends AbstractService {
  public static readonly ITEM_NAME = "contracts";

  async getContracts(term: string = "", group: string = "", property: string = "title"): Promise<Contract[]> {
    let localResponse = this.getLocalStorage(this.getItemName(ContractService.ITEM_NAME, term, group, property)) as Contract[]|null
    if (localResponse) {
      return localResponse
    }

    let response = await axios.get(API_URL + ContractService.ITEM_NAME + utils.addParameters(term, group, property))
    let contracts = <Contract[]>response.data['hydra:member'];
    this.setLocalStorage(contracts, this.getItemName(ContractService.ITEM_NAME, term, group, property))
    return contracts
  }

  async getContrat(id: string, detail: boolean = false): Promise<Contract>{
    let term = ''
    if (detail) {
      term = 'detail/'
    }
    let response = await axios.get<Contract>(API_URL + ContractService.ITEM_NAME + '/' + term +  id)
    return response.data
  }
}

export default new ContractService();