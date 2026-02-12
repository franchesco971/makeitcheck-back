import axios from 'axios';
import { API_URL } from '../config';
import socialNetwork from '../models/socialNetwork'

class SocialNetworksService {
  public static readonly ITEM_NAME = "socialNetworks";

  async getSocialNetworks(): Promise<socialNetwork[]> {
    let localResponse = this.getLocalSocialNetworks()
    if (localResponse) {
      return localResponse
    }

    // return axios.get(API_URL + 'social_networks').then<socialNetwork[]>(response => response.data['hydra:member'])
    let response = await axios.get(API_URL + 'social_networks')
    // console.log(response)
    // console.log(response.data['hydra:member'] as socialNetwork[])
    let socialNetworks = <socialNetwork[]>response.data['hydra:member'];
    this.setSocialNetworks(socialNetworks)
    return socialNetworks
  }

  setSocialNetworks(networks: socialNetwork[]) {
    localStorage.setItem(SocialNetworksService.ITEM_NAME, JSON.stringify(networks))
  }

  getLocalSocialNetworks() : socialNetwork[] | null {
    return JSON.parse(localStorage.getItem(SocialNetworksService.ITEM_NAME) || 'null')
  }
}

export default new SocialNetworksService();