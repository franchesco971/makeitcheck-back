import axios from 'axios';
import { API_URL } from '../config';
import Location from '../models/Location';

abstract class AbstractService {


  setLocalStorage(objects: Object[], itemName: string): void {
    localStorage.setItem(itemName, JSON.stringify(objects))
  }

  getLocalStorage(itemName: string) : Object[] | null {
    return JSON.parse(localStorage.getItem(itemName) || 'null')
  }

  getItemName(itemName: string, term: string = "", group: string = "", property: string = ""): string {
    if (term + group + property == "") {
      return itemName
    }
    return itemName + "_" + term + group + property
  }
}

export default AbstractService;