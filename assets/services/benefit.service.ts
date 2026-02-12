import axios from 'axios';
import { API_URL } from '../config';
import Benefit from '../models/Benefit';
import utils from './utils';

class BenefitService {
  public static readonly ITEM_NAME = "benefits";

  async getBenefits(): Promise<Benefit[]> {
    let localResponse = this.getLocalBenefits()
    if (localResponse) {
      return localResponse
    }

    let response = await axios.get(API_URL + BenefitService.ITEM_NAME)
    let benefits = <Benefit[]>response.data['hydra:member'];
    this.setBenefits(benefits)
    return benefits
  }

  setBenefits(benefits: Benefit[]) {
    localStorage.setItem(BenefitService.ITEM_NAME, JSON.stringify(benefits))
  }

  getLocalBenefits() : Benefit[] | null {
    return JSON.parse(localStorage.getItem(BenefitService.ITEM_NAME) || 'null')
  }

  // getBenefitIris(benefits: Benefit[]): string[] {
  //   let benefitIris = <string[]>[];
  //   benefits.map((benefit) => {
  //     if(benefit.id ?? null) {
  //       benefitIris.push(utils.getColApiRessourceName('benefit', benefit.id))
  //     }      
  //   })

  //   return benefitIris;
  // }

  getBenefitIris(benefits: Benefit[]): Benefit[] {
    // console.log(benefits)
    // let benefitIris = <Benefit[]>[];
    let benefitIris = benefits.map((benefit) => {
      // if(benefit.id ?? null) {
        // benefitIris.push(utils.getColApiRessourceName('benefit', benefit.id))
        return {...benefit, iri: utils.getColApiRessourceName('benefit', benefit.id), contractId: benefit.contractId ?? ''}
      // }      
    })

    return benefitIris;
  }
}

export default new BenefitService();