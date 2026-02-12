import * as React from 'react';
import { ControlLabel, Form, FormControl, FormGroup, Icon, IconButton, InputPicker } from 'rsuite';
import { ItemDataType } from 'rsuite/lib/@types/common';
import PlusIcon from '@rsuite/icons/Plus';
import MinusIcon from '@rsuite/icons/Minus';
import Benefit from '../../../models/Benefit';
import Project from '../../../models/Project';
import benefitService from '../../../services/benefit.service';
import LocationService from '../../../services/Location.service';
import Contract from '../../../models/Contract.';

interface StepThreeProps {
    createProject: (event: React.FormEvent<HTMLFormElement>) => void
    // changeBenefitFields: (index?: number, type?: string) => void
    // benefitFields: Benefit[]
    // benefits: InputPickerData[],
    // handleSelectBenefit: (index: number, benefit: Benefit, item: ItemDataType) => void
    validateStep: (event: React.SyntheticEvent<Element, Event>, step: number, ref: React.MutableRefObject<any>, value?: boolean) => void,
    // formValue: project
    project: Project,
    setProject: React.Dispatch<React.SetStateAction<Project>>
}

interface InputPickerData {
    label: string;
    value: string;
}

interface formValueObject {
    [key: string]: any
}

const StepThree: React.FunctionComponent<StepThreeProps> = ({
    createProject, 
    // changeBenefitFields, 
    // benefitFields, 
    // benefits, 
    // handleSelectBenefit, 
    validateStep, 
    project,
    setProject
}) => {

    const formRef = React.useRef()
    const [benefits, setBenefits] = React.useState([] as InputPickerData[])
    const [benefitFields, setbenefitFields] = React.useState<Benefit[]>([])

    const changeBenefitFields = (index: number = 0, type: string = 'add') => {
        let benefitsTab = [...benefitFields];
        // console.log(index, type, benefitsTab)
        if (type == 'add') {
            benefitsTab.push(new Benefit)

        } else {
            benefitsTab.splice(index, 1)
        }
        // console.log(benefitsTab)
        setbenefitFields(benefitsTab)
    }

    const handleSelectBenefit = (index: number, benefit: Benefit, item: ItemDataType) => {
        console.log(benefit)
        let benefitsTab = [...benefitFields];
        console.log(benefitsTab)
        let benefitTab = benefitsTab[index];
        // let event = project.event ?? null
        benefitTab.id = item.value
        benefitTab.label = item.label
        // benefitTab.isNew = benefit.isNew
        benefitsTab[index] = benefitTab
        setbenefitFields(benefitsTab)

        // if (benefit.isNew) {
            setProject({ ...project, ['benefits']: benefitsTab })
        // }
        
        // if (!benefit.isNew) {
        //     setProject({ ...project, ['benefits']: benefitsTab })
        // }      
    }

    const defaultFormValue = {
        benefitFields: project.benefits
    }

    const [formValue, setFormValue] = React.useState<Record<string, any>>(defaultFormValue)

    const getBenefitsFields = () => {
        // let benefitsTab = [] as Benefit[];
        // let formValueObj = []
        let formValueObj: formValueObject = {}
        // let contracts = [] as Contract[]
        // console.log(benefitFields)
        let benefitsTab = project.contracts?.map((contract, index) => {
            // benefitsTab.push({id: benefit.id, label: benefit.label})
            let benefitindex = 'benefits_' + index
            // formValueObj.push(contract.benefit?.id)
            formValueObj[benefitindex] = contract.benefit?.id
            // contracts[contract.benefit?.id] = 
            return {id: contract.benefit?.id ?? '', label: contract.benefit?.label ?? '', isNew: false, contractId: contract.id ?? ''}
        })
        console.log(formValueObj)
        setFormValue(formValueObj)
        console.log(benefitsTab)
        setbenefitFields(benefitsTab ?? [])
    }
    // console.log(benefits)
    React.useEffect(() => {
        console.log('step3 init')
        async function init() {
            const benefitsReq = await benefitService.getBenefits()
            const tabBenefits = benefitsReq.map((benefit) => {
                return { label: benefit.label, value: benefit.id }
            })
            // console.log(benefits)
            // console.log(tabBenefits)
            setBenefits(tabBenefits)

            
        }
        // console.log(benefits)
        init()
    }, [])

    React.useEffect(() => {
        // console.log('step3 id')
        // function init() {
            
        //     getBenefitsFields()
        //     // console.log(benefitFields)
        //     // setFormValue({benefits: 3, benefits: 1})
        // }
        // console.log(formValue)
        
        getBenefitsFields()
    }, [project.id])

    return (
        <>
            <h3>Prestations</h3>
            <Form ref={formRef} formValue={formValue} onSubmit={(checkStatus: boolean, event: React.FormEvent<HTMLFormElement>) => createProject(event)} 
                onChange={formValue => setFormValue(formValue)}
            >
                <FormGroup>
                    <ControlLabel>Prestations</ControlLabel>
                    <IconButton onClick={(event: React.SyntheticEvent<Element, Event>) => changeBenefitFields()} icon={<PlusIcon />}>Add</IconButton>

                    {
                        benefitFields.map((benefit, index) => (
                            <div key={index}>
                                <FormControl key={'benefitFields' + index} name={'benefits_'+index} data={benefits} 
                                    style={{ width: 224, display: 'block', marginBottom: 10  }} 
                                    onSelect={(value: any, item: ItemDataType, event: React.SyntheticEvent<HTMLSelectElement, Event>) => handleSelectBenefit(index, benefit, item)} 
                                    accepter={InputPicker}/> 
                                <IconButton key={'remove_benefitFields' + index}
                                    onClick={(event: React.SyntheticEvent<Element, Event>) => changeBenefitFields(index, 'remove')}
                                    icon={<MinusIcon />}
                                >
                                    Delete
                                </IconButton>
                            </div>
                        ))
                    }
                    {/* <InputPicker data={benefits} style={{ width: 224 }} /> */}
                </FormGroup>
                <IconButton onClick={(event: React.SyntheticEvent<Element, Event>) => validateStep(event, 2, formRef, false)} icon={<Icon icon="arrow-left" />} placement="left">
                    Retour
                </IconButton>
                <IconButton icon={<Icon icon="arrow-right" />} placement="right" type="submit">
                    Valider
                </IconButton>
            </Form>
        </>
    );
}

export default StepThree;