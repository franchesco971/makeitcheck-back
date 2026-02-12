import axios from 'axios';
import { API_URL } from '../config';
import FrenchDepartment from '../models/FrenchDepartment';
import FrenchRegion from '../models/FrenchRegion';
import Location from '../models/Location';
import AbstractService from './AbstractService';

class LocationService extends AbstractService {
  public static readonly ITEM_NAME = "locations";
  public static readonly ITEM_NAME_DEPARTMENT = "french_departments";
  public static readonly ITEM_NAME_REGION = "french_regions";

  async getLocations() : Promise<Location[]>{
    let localResponse = <Location[]>this.getLocalStorage(LocationService.ITEM_NAME)
    if (localResponse) {
      return localResponse
    }

    let response = await axios.get(API_URL + LocationService.ITEM_NAME)
    let locations = <Location[]>response.data['hydra:member']
    this.setLocalStorage(locations, LocationService.ITEM_NAME)
    return locations
  }

  async getDepartments(idRegion? : string) : Promise<FrenchDepartment[]> {
    let itemName = idRegion ? LocationService.ITEM_NAME_DEPARTMENT + "_" + idRegion : LocationService.ITEM_NAME_DEPARTMENT;

    let localResponse = <FrenchDepartment[]>this.getLocalStorage(itemName)
    if (localResponse) {
      return localResponse
    }

    let parameters = idRegion ? "?region=" + idRegion : ""

    let response = await axios.get(API_URL + LocationService.ITEM_NAME_DEPARTMENT + parameters)
    let departments = <FrenchDepartment[]>response.data['hydra:member']
    this.setLocalStorage(departments, itemName)
    return departments
  }

  async getRegions() : Promise<FrenchRegion[]> {
    let localResponse = <FrenchRegion[]>this.getLocalStorage(LocationService.ITEM_NAME_REGION)
    if (localResponse) {
      return localResponse
    }

    let response = await axios.get(API_URL + LocationService.ITEM_NAME_REGION)
    let regions = <FrenchRegion[]>response.data['hydra:member']
    this.setLocalStorage(regions, LocationService.ITEM_NAME_REGION)
    return regions
  }
}

export default new LocationService();