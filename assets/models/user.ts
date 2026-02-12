// export default interface User {
//     id: number,
//     firstName: string, 
//     email: string, 
//     lastName: string,
//     password: string,
//     job: object, 
//     links: object, 
//     rates: object

import Project from "./Project";
import Job from "./Job";
import Link from "./Link";
import Rate from "./Rate";
import utils from "../services/utils";
import Request from "./Request";

// }
export default class User {
    constructor(data?: object) {
        if (!!data) {
            console.log(data)
            Object.assign(this, data);
        }
        this.links = [] as Link[]
        this.projects = [] as Project[]
    }

    '@id': string
    id: number;
    firstName: string; 
    email: string;
    lastName: string;
    password: string;
    passwordConfirmation: string;
    job?: Job;
    links: Link[]
    rates?: Rate[]
    description: string
    phoneNumber: string
    projects: Project[]
    username: string
    requests: Request[]
}