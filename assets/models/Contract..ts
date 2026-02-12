import Benefit from "./Benefit"
import Project from "./Project"
import Request from "./Request"
import User from "./user"

export default class Contract {
    id?: string
    status: number
    score?: number
    contractDate?: string
    modelContract?: object
    project?: Project
    benefit?: Benefit
    requestDate?: string
    requests?: Request[]
}