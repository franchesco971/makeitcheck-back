import axios from 'axios';
import { API_URL } from '../config';
import Request from '../models/Request';
import AbstractService from './AbstractService';
import utils from './utils';

class RequestService extends AbstractService {
  public static readonly ITEM_NAME = "requests";

  async getRequests(term: string = "", group: string = "", property: string = ""): Promise<Request[]> {
    let localResponse = this.getLocalStorage(this.getItemName(RequestService.ITEM_NAME, term, group, property)) as Request[]|null
    if (localResponse) {
      return localResponse
    }

    let response = await axios.get(API_URL + RequestService.ITEM_NAME + utils.addParameters(term, group, property))
    let requests = <Request[]>response.data['hydra:member'];
    this.setLocalStorage(requests, this.getItemName(RequestService.ITEM_NAME, term, group, property))
    return requests
  }
}

export default new RequestService();