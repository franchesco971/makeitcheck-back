import Contract from "./Contract."

export default class Benefit {
    id: string
    label: string
    contracts?: Contract[]

    isNew?: boolean = true
    contractId?: string
    iri?:string
}